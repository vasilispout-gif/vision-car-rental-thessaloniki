<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\PageUrls;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Addresses that no route knows: a page's custom address from "Links σελίδων", then a redirect
 * from the redirects table (old addresses), else 404.
 */
class PageController extends Controller
{
    public function __invoke(Request $request)
    {
        $path = trim($request->path(), '/');
        $locale = 'el';
        $slug = $path;
        if (str_starts_with($path, 'en/')) {
            [$locale, $slug] = ['en', substr($path, 3)];
        }

        if (in_array($request->method(), ['GET', 'HEAD'], true) && ($page = PageUrls::find($locale, $slug))) {
            app()->setLocale($locale);
            \Carbon\Carbon::setLocale($locale);
            [$name, $params] = PageUrls::route($page);
            $request->attributes->set('page', [$name, $params]);
            $site = app(SiteController::class);

            return match ($name) {
                'airport' => $site->airport(),
                'nocard', 'chalkidiki' => $site->landing($name),
                'faq' => $site->faq(),
                'contact' => $site->contact(),
                'terms', 'privacy' => $site->page($name),
                'category' => $site->category($params['slug']),
            };
        }

        $redirect = DB::table('redirects')->where('from_path', $path)->first();
        if ($redirect) {
            DB::table('redirects')->where('id', $redirect->id)->update(['hits' => $redirect->hits + 1, 'last_hit_at' => now()]);
            $to = preg_match('#^https?://#', $redirect->to_path) ? $redirect->to_path : url($redirect->to_path);

            return redirect()->to($to, (int) $redirect->code);
        }

        abort(404);
    }
}

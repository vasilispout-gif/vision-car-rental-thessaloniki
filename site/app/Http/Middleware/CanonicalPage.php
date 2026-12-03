<?php

namespace App\Http\Middleware;

use App\Support\Locale;
use App\Support\PageUrls;
use Closure;
use Illuminate\Http\Request;

/**
 * Built-in page addresses (/faqs, /c/small, /en/terms, ...) answer with a 301 to the address set
 * in "Links σελίδων", so Google and old links always land on one address per page.
 */
class CanonicalPage
{
    public function handle(Request $request, Closure $next)
    {
        $route = $request->route();
        $name = (string) $route?->getName();
        $base = str_starts_with($name, 'en.') ? substr($name, 3) : $name;
        if ($request->isMethod('GET') && PageUrls::pageKey($base, $route->parameters())) {
            $target = Locale::route($base, $route->parameters());
            if (rtrim(parse_url($target, PHP_URL_PATH) ?? '/', '/') !== rtrim('/'.$request->path(), '/')) {
                $query = $request->getQueryString();

                return redirect()->to($target.($query ? '?'.$query : ''), 301);
            }
        }

        return $next($request);
    }
}

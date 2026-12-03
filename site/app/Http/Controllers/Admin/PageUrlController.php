<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Locale;
use App\Support\PageUrls;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Admin → "Links σελίδων": the address of every page in Greek and English, and the 301 redirects. */
class PageUrlController extends Controller
{
    public function index()
    {
        $categories = Category::all()->keyBy('slug');
        $rows = [];
        foreach (PageUrls::pages() as $page => $label) {
            $c = str_starts_with($page, 'category:') ? $categories[substr($page, 9)] ?? null : null;
            $rows[] = [
                'page' => $page,
                'label' => $label,
                'el' => PageUrls::custom($page, 'el'),
                'en' => PageUrls::custom($page, 'en'),
                'builtin_el' => PageUrls::builtIn($page, 'el'),
                'builtin_en' => PageUrls::builtIn($page, 'en'),
                'url_el' => PageUrls::url($page, 'el'),
                'url_en' => PageUrls::url($page, 'en'),
                // Text for the "suggest" button: the page heading (H1) in each language.
                'title_el' => $c ? ($c->h1_el ?: $c->name_el) : PageUrls::FIXED[$page]['title_el'],
                'title_en' => $c ? ($c->h1_en ?: $c->name_en ?: $c->name_el) : PageUrls::FIXED[$page]['title_en'],
                'recommended' => PageUrls::RECOMMENDED[$page] ?? null,
            ];
        }

        return view('admin.urls', [
            'rows' => $rows,
            'redirects' => DB::table('redirects')->orderByDesc('updated_at')->get()->each(function ($r) { $r->live = PageUrls::isLive($r->from_path); }),
            'home' => [Locale::route('home', [], 'el'), Locale::route('home', [], 'en')],
        ]);
    }

    public function update(Request $request)
    {
        $pages = array_keys(PageUrls::pages());
        $input = (array) $request->input('urls', []);
        $errors = [];
        $wanted = [];
        foreach ($pages as $page) {
            foreach (['el', 'en'] as $locale) {
                $value = strtolower(trim((string) ($input[$page][$locale] ?? ''), " /\t"));
                $wanted[$page][$locale] = $value;
            }
        }
        // Addresses in use after saving, to catch two pages with the same address.
        foreach (['el', 'en'] as $locale) {
            $taken = [];
            foreach ($pages as $page) {
                $path = $wanted[$page][$locale] ?: PageUrls::builtIn($page, $locale);
                if (isset($taken[$path])) {
                    $errors["urls.$page.$locale"] = 'Η διεύθυνση /'.($locale === 'en' ? 'en/' : '').$path.' δίνεται σε δύο σελίδες.';
                }
                $taken[$path] = $page;
            }
            foreach ($pages as $page) {
                $path = $wanted[$page][$locale];
                if ($path !== '' && ($problem = PageUrls::problem($page, $locale, $path, $taken))) {
                    $errors["urls.$page.$locale"] = 'Η διεύθυνση /'.($locale === 'en' ? 'en/' : '').$path.': '.$problem.'.';
                }
            }
        }
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        $changed = PageUrls::saveAll($wanted);

        return back()->with('status', $changed
            ? "Αποθηκεύτηκε. Άλλαξαν $changed διευθύνσεις· οι παλιές οδηγούν αυτόματα (301) στις νέες."
            : 'Δεν άλλαξε καμία διεύθυνση.');
    }

    public function storeRedirect(Request $request)
    {
        $data = $request->validate([
            'from_path' => ['required', 'string', 'max:191'],
            'to_path' => ['required', 'string', 'max:500'],
            'code' => ['required', 'in:301,302'],
        ], [], ['from_path' => 'Από', 'to_path' => 'Προς']);

        $from = trim(strtolower((string) (parse_url($data['from_path'], PHP_URL_PATH) ?? '')), '/');
        $to = trim($data['to_path']);
        if (! preg_match('#^https?://#', $to)) {
            $host = parse_url($to, PHP_URL_HOST);
            if ($host && $host !== parse_url(url('/'), PHP_URL_HOST)) {
                $to = 'https://'.ltrim(preg_replace('#^//#', '', $to), '/');
            } else {
                $path = parse_url($to, PHP_URL_PATH) ?? '';
                $fragment = parse_url($to, PHP_URL_FRAGMENT);
                $to = '/'.ltrim($path, '/').($fragment ? '#'.$fragment : '');
            }
        }
        if ($from === '' || ! preg_match('#^[a-z0-9._~/%-]+$#', $from)) {
            throw ValidationException::withMessages(['from_path' => 'Γράψτε την παλιά διεύθυνση, π.χ. /palia-selida (χωρίς το domain).']);
        }
        if (PageUrls::isLive($from)) {
            throw ValidationException::withMessages(['from_path' => 'Η /'.$from.' είναι διεύθυνση σελίδας που λειτουργεί· αλλάξτε τη από τον πίνακα πάνω.']);
        }
        if (trim($to, '/') === $from) {
            throw ValidationException::withMessages(['to_path' => 'Η ανακατεύθυνση δείχνει στον εαυτό της.']);
        }

        DB::table('redirects')->updateOrInsert(['from_path' => $from], ['to_path' => $to, 'code' => (int) $data['code'], 'note' => null, 'updated_at' => now(), 'created_at' => now()]);
        PageUrls::tidyRedirects();

        return back()->with('status', 'Η ανακατεύθυνση /'.$from.' αποθηκεύτηκε.');
    }

    public function destroyRedirect(int $redirect)
    {
        DB::table('redirects')->where('id', $redirect)->delete();

        return back()->with('status', 'Η ανακατεύθυνση διαγράφηκε.');
    }
}

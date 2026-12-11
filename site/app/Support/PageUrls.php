<?php

namespace App\Support;

use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Addresses of the public pages, editable in the admin ("Links σελίδων").
 *
 * Each page has a built-in address (/faqs, /c/small, /en/terms, ...). A custom address saved in
 * the page_urls table replaces it: links everywhere use the new one, the built-in address answers
 * with a 301 to it, and every older custom address is kept in the redirects table.
 *
 * Page keys: "faq", "contact", "terms", "privacy" and "category:{slug}".
 */
class PageUrls
{
    /** Fixed pages: route name => built-in path per language and the admin label. */
    public const FIXED = [
        'airport' => ['el' => 'aerodromio', 'en' => 'airport', 'label' => 'Αεροδρόμιο Θεσσαλονίκης', 'title_el' => 'Ενοικίαση αυτοκινήτου στο αεροδρόμιο Θεσσαλονίκης', 'title_en' => 'Car rental at Thessaloniki Airport'],
        'nocard' => ['el' => 'xoris-karta', 'en' => 'no-credit-card', 'label' => 'Χωρίς πιστωτική κάρτα', 'title_el' => 'Ενοικίαση αυτοκινήτου χωρίς πιστωτική κάρτα στη Θεσσαλονίκη', 'title_en' => 'Car rental in Thessaloniki with no credit card'],
        'chalkidiki' => ['el' => 'chalkidiki', 'en' => 'halkidiki', 'label' => 'Χαλκιδική', 'title_el' => 'Ενοικίαση αυτοκινήτου για Χαλκιδική', 'title_en' => 'Car rental for Halkidiki'],
        'faq' => ['el' => 'faqs', 'en' => 'faqs', 'label' => 'Συχνές ερωτήσεις', 'title_el' => 'Συχνές ερωτήσεις ενοικίαση αυτοκινήτου Θεσσαλονίκη', 'title_en' => 'Car rental Thessaloniki FAQ'],
        'contact' => ['el' => 'contact', 'en' => 'contact', 'label' => 'Επικοινωνία', 'title_el' => 'Επικοινωνία', 'title_en' => 'Contact'],
        'terms' => ['el' => 'oroi', 'en' => 'terms', 'label' => 'Όροι ενοικίασης', 'title_el' => 'Όροι ενοικίασης', 'title_en' => 'Rental terms'],
        'privacy' => ['el' => 'aporrito', 'en' => 'privacy', 'label' => 'Πολιτική απορρήτου', 'title_el' => 'Πολιτική απορρήτου', 'title_en' => 'Privacy policy'],
    ];

    /** First parts of addresses the site already uses, so no page may take them. */
    public const RESERVED = ['admin', 'login', 'logout', 'availability', 'booking', 'sitemap', 'sitemap.xml', 'robots.txt',
        'api', 'storage', 'images', 'css', 'js', 'fonts', 'video', 'build', 'vendor', 'c', 'en', 'el', 'blog', 'index.php', 'favicon.ico', 'up'];

    /** Recommended addresses (short, Greeklish, with the search words people use). */
    public const RECOMMENDED = [
        'airport' => ['enoikiasi-autokinitou-aerodromio-thessalonikis', 'thessaloniki-airport-car-rental'],
        'nocard' => ['enoikiasi-autokinitou-xoris-pistotiki-karta-thessaloniki', 'car-rental-thessaloniki-no-credit-card'],
        'chalkidiki' => ['enoikiasi-autokinitou-chalkidiki', 'halkidiki-car-rental'],
        'faq' => ['syxnes-erotiseis', 'faq'],
        'contact' => ['epikoinonia', 'contact'],
        'terms' => ['oroi-enoikiasis', 'rental-terms'],
        'privacy' => ['politiki-aporritou', 'privacy-policy'],
        'category:cars' => ['enoikiasi-autokinitou-thessaloniki', 'car-rental-thessaloniki'],
        'category:small' => ['mikra-autokinita-thessaloniki', 'small-car-rental-thessaloniki'],
        'category:medium' => ['mesaia-autokinita-thessaloniki', 'medium-car-rental-thessaloniki'],
        'category:large' => ['oikogeneiaka-autokinita-thessaloniki', 'family-car-rental-thessaloniki'],
        'category:crossover-suv' => ['enoikiasi-suv-thessaloniki', 'suv-rental-thessaloniki'],
        'category:luxury-convertible' => ['enoikiasi-cabrio-thessaloniki', 'convertible-car-rental-thessaloniki'],
        'category:vip-van' => ['vip-van-thessaloniki', 'vip-van-rental-thessaloniki'],
    ];

    public const SLUG_PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    /** @var array{0: array<string, string>, 1: array<string, string>}|null [page|locale => path, locale|path => page] */
    private static ?array $map = null;

    public static function flush(): void
    {
        self::$map = null;
    }

    private static function map(): array
    {
        if (self::$map === null) {
            $byPage = $byPath = [];
            try {
                if (Schema::hasTable('page_urls')) {
                    foreach (DB::table('page_urls')->get(['page', 'locale', 'path']) as $r) {
                        $byPage[$r->page.'|'.$r->locale] = $r->path;
                        $byPath[$r->locale.'|'.$r->path] = $r->page;
                    }
                }
            } catch (\Throwable) {
                // No database yet (install): built-in addresses only.
            }
            self::$map = [$byPage, $byPath];
        }

        return self::$map;
    }

    /** Page key for a route name and its parameters, or null if the route is not an editable page. */
    public static function pageKey(string $name, mixed $params = []): ?string
    {
        if (isset(self::FIXED[$name])) {
            return $name;
        }
        if ($name === 'category') {
            $slug = is_array($params) ? ($params['slug'] ?? $params[0] ?? null) : $params;

            return is_string($slug) && $slug !== '' ? 'category:'.$slug : null;
        }

        return null;
    }

    /** [route name, parameters] for a page key. */
    public static function route(string $page): array
    {
        return str_starts_with($page, 'category:') ? ['category', ['slug' => substr($page, 9)]] : [$page, []];
    }

    /** Custom address of a page (without /en), or null when it uses the built-in one. */
    public static function custom(string $page, string $locale): ?string
    {
        return self::map()[0][$page.'|'.$locale] ?? null;
    }

    /** Built-in address of a page (without /en). */
    public static function builtIn(string $page, string $locale): string
    {
        return str_starts_with($page, 'category:') ? 'c/'.substr($page, 9) : self::FIXED[$page][$locale];
    }

    /** Address used now (without /en). A hidden category (CategoryCatalog::HIDDEN) uses the cars page's address. */
    public static function path(string $page, string $locale): string
    {
        if (self::isHidden($page)) {
            $page = 'category:cars';
        }

        return self::custom($page, $locale) ?? self::builtIn($page, $locale);
    }

    /** Is this the page of a hidden category? Its addresses lead to the cars page. */
    public static function isHidden(string $page): bool
    {
        return str_starts_with($page, 'category:') && CategoryCatalog::isHidden(substr($page, 9));
    }

    /** Full URL of a page in a language. */
    public static function url(string $page, string $locale): string
    {
        return url(($locale === 'en' ? 'en/' : '').self::path($page, $locale));
    }

    /** Page with this custom address, or null. */
    public static function find(string $locale, string $path): ?string
    {
        return self::map()[1][$locale.'|'.$path] ?? null;
    }

    /** The page an address belongs to (custom or built-in), as [page, locale], or null. "en/c/small" → ["category:small", "en"]. */
    public static function identify(string $path): ?array
    {
        $path = trim(strtolower(strtok($path, '?#') ?: ''), '/');
        $locale = 'el';
        if ($path === 'en' || str_starts_with($path, 'en/')) {
            $locale = 'en';
            $path = ltrim(substr($path, 2), '/');
        }
        if ($page = self::find($locale, $path)) {
            return [$page, $locale];
        }
        if (preg_match('#^c/([a-z0-9-]+)$#', $path, $m)) {
            return ['category:'.$m[1], $locale];
        }
        foreach (self::FIXED as $page => $p) {
            if ($p[$locale] === $path) {
                return [$page, $locale];
            }
        }

        return null;
    }

    /** Is a page served at this address right now ("en/faq", "syxnes-erotiseis")? */
    public static function isLive(string $path): bool
    {
        $path = trim($path, '/');
        $found = self::identify($path);

        return $found && trim(parse_url(self::url(...$found), PHP_URL_PATH) ?? '', '/') === $path;
    }

    /**
     * A site link written as a path ("/c/small", "/faqs#q3") as a URL in the language shown, following
     * the current address of the page. Unknown paths keep the language prefix only.
     */
    public static function siteUrl(string $path): string
    {
        $locale = Locale::current();
        $suffix = '';
        if (preg_match('/[?#].*$/', $path, $m)) {
            $suffix = $m[0];
            $path = substr($path, 0, -strlen($suffix));
        }
        $found = self::identify(($locale === 'en' ? '/en' : '').$path);

        return $found ? self::url($found[0], $locale).$suffix : url(($locale === 'en' ? '/en' : '').$path).$suffix;
    }

    /** All editable pages, in admin order: [page => label]. */
    public static function pages(): array
    {
        $pages = [];
        foreach (self::FIXED as $key => $p) {
            $pages[$key] = $p['label'];
        }
        foreach (Category::visible()->orderByRaw('COALESCE(parent_id, id), parent_id IS NOT NULL, sort_order')->get() as $c) {
            $pages['category:'.$c->slug] = ($c->parent_id ? '↳ ' : '').$c->name_el;
        }

        return $pages;
    }

    /** Problem with an address for a page, or null if it can be used. */
    public static function problem(string $page, string $locale, string $path, array $taken = []): ?string
    {
        if (strlen($path) > 80) {
            return 'έως 80 χαρακτήρες';
        }
        if (! preg_match(self::SLUG_PATTERN, $path)) {
            return 'μόνο λατινικά πεζά (a-z), αριθμοί και παύλες, χωρίς κενά και χωρίς παύλα στην αρχή ή στο τέλος';
        }
        if (in_array($path, self::RESERVED, true) || file_exists(public_path($path))) {
            return 'η διεύθυνση /'.$path.' χρησιμοποιείται ήδη από το σύστημα';
        }
        foreach (self::FIXED as $other => $p) {
            if ($other !== $page && $p[$locale] === $path) {
                return 'είναι η διεύθυνση της σελίδας «'.$p['label'].'»';
            }
        }
        if (isset($taken[$path]) && $taken[$path] !== $page) {
            return 'την έχει ήδη άλλη σελίδα';
        }
        // A hidden category keeps its address (it leads to the cars page) until the category comes back.
        if (($owner = self::find($locale, $path)) && $owner !== $page && self::isHidden($owner)) {
            return 'την κρατά η κρυφή κατηγορία «'.substr($owner, 9).'» (οδηγεί στα αυτοκίνητα)';
        }

        return null;
    }

    /** Greek text → address: "Ενοικίαση SUV στη Θεσσαλονίκη" → "enoikiasi-suv-sti-thessaloniki". Same rules as the admin's suggest button. */
    public static function slugify(string $text): string
    {
        $text = mb_strtolower(\Normalizer::normalize($text, \Normalizer::FORM_D) ?: $text);
        $text = preg_replace('/\p{Mn}/u', '', $text);
        $pairs = ['ου' => 'ou', 'αι' => 'ai', 'ει' => 'ei', 'οι' => 'oi', 'αυ' => 'av', 'ευ' => 'ev', 'γγ' => 'ng', 'γκ' => 'gk', 'θ' => 'th', 'χ' => 'ch', 'ψ' => 'ps', 'ξ' => 'x'];
        $text = strtr($text, $pairs);
        $text = strtr($text, ['α' => 'a', 'β' => 'v', 'γ' => 'g', 'δ' => 'd', 'ε' => 'e', 'ζ' => 'z', 'η' => 'i', 'ι' => 'i', 'κ' => 'k', 'λ' => 'l',
            'μ' => 'm', 'ν' => 'n', 'ο' => 'o', 'π' => 'p', 'ρ' => 'r', 'σ' => 's', 'ς' => 's', 'τ' => 't', 'υ' => 'y', 'φ' => 'f', 'ω' => 'o', '&' => ' ']);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);

        return substr(trim($text, '-'), 0, 80);
    }

    /**
     * Saves addresses ([page => [locale => path or ""]], "" = built-in) and keeps every old address
     * working with a 301. Pages may swap addresses in one save. Returns how many addresses changed.
     */
    public static function saveAll(array $wanted): int
    {
        $changes = [];
        foreach ($wanted as $page => $paths) {
            foreach ($paths as $locale => $new) {
                $new = $new === '' ? null : $new;
                $old = self::custom($page, $locale);
                if ($new !== $old) {
                    $changes[] = [$page, $locale, $old, $new, self::path($page, $locale)];
                }
            }
        }
        if (! $changes) {
            return 0;
        }
        DB::transaction(function () use ($changes) {
            foreach ($changes as [$page, $locale]) {
                DB::table('page_urls')->where(['page' => $page, 'locale' => $locale])->delete();
            }
            foreach ($changes as [$page, $locale, , $new]) {
                if ($new !== null) {
                    DB::table('page_urls')->insert(['page' => $page, 'locale' => $locale, 'path' => $new, 'created_at' => now(), 'updated_at' => now()]);
                }
            }
            self::flush();
            foreach ($changes as [$page, $locale, $old, , $before]) {
                // The old custom address keeps working (a built-in one always does, through the page's route).
                $prefix = $locale === 'en' ? 'en/' : '';
                if ($old !== null && $before !== self::path($page, $locale)) {
                    DB::table('redirects')->updateOrInsert(['from_path' => $prefix.$old],
                        ['to_path' => '/'.$prefix.self::path($page, $locale), 'code' => 301, 'note' => null, 'updated_at' => now(), 'created_at' => now()]);
                }
            }
            self::tidyRedirects();
        });

        return count($changes);
    }

    /**
     * Keeps the redirects one hop long: each target is a page's current address, and no redirect
     * points at an old address. Redirects whose address now has a page stay, unused, for when it moves again.
     */
    public static function tidyRedirects(): void
    {
        self::flush();
        $chain = DB::table('redirects')->pluck('to_path', 'from_path')->all();
        foreach (DB::table('redirects')->get() as $r) {
            $from = trim($r->from_path, '/');
            if (self::isLive($from)) {
                continue;   // a page lives here now and wins; the redirect wakes up if the page moves again
            }
            $to = $r->to_path;
            // Follow other redirects to the end of the chain (an address that moved twice).
            for ($i = 0; $i < 10 && ! preg_match('#^https?://#', $to) && ! self::isLive(trim(strtok($to, '#') ?: '/', '/')); $i++) {
                $next = $chain[trim(strtok($to, '#') ?: '/', '/')] ?? null;
                if ($next === null || $next === $to) {
                    break;
                }
                $to = $next;
            }
            if (! preg_match('#^https?://#', $to) && ($target = self::identify($to))) {
                $suffix = preg_match('/#.*$/', $to, $m) ? $m[0] : '';
                $to = '/'.trim(parse_url(self::url(...$target), PHP_URL_PATH) ?? '', '/').$suffix;
            }
            if (trim(strtok($to, '#') ?: '/', '/') === $from && ! str_contains($to, '#')) {
                DB::table('redirects')->where('id', $r->id)->delete();
            } elseif ($to !== $r->to_path) {
                DB::table('redirects')->where('id', $r->id)->update(['to_path' => $to, 'updated_at' => now()]);
            }
        }
    }
}

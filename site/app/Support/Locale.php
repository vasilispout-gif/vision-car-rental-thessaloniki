<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Site languages: Greek at "/" (default), English under "/en".
 * Public routes exist twice: "home" and "en.home", "category" and "en.category", ...
 */
class Locale
{
    public const SUPPORTED = ['el', 'en'];

    public static function current(): string
    {
        return app()->getLocale() === 'en' ? 'en' : 'el';
    }

    public static function isEn(): bool
    {
        return self::current() === 'en';
    }

    /** route() in the language being shown. Editable pages use their address from the admin ("Links σελίδων"). */
    public static function route(string $name, mixed $params = [], ?string $locale = null): string
    {
        $locale ??= self::current();
        if ($page = PageUrls::pageKey($name, $params)) {
            return PageUrls::url($page, $locale);
        }
        $target = $locale === 'en' ? 'en.'.$name : $name;

        return route(Route::has($target) ? $target : $name, $params);
    }

    /** Address of the current page in each language (for hreflang and the language switch), or [] if the page has one language. */
    public static function alternates(): array
    {
        if ($page = request()->attributes->get('page')) {
            [$base, $params] = $page;   // reached by its custom address (PageController)
        } else {
            $route = request()->route();
            $name = $route?->getName();
            if (! $name) {
                return [];
            }
            $base = str_starts_with($name, 'en.') ? substr($name, 3) : $name;
            $params = $route->parameters();
        }
        if (! Route::has($base) || ! Route::has('en.'.$base)) {
            return [];
        }

        return ['el' => self::route($base, $params, 'el'), 'en' => self::route($base, $params, 'en')];
    }

    /** A database field in the current language, falling back to Greek: field($category, 'h1') → h1_en / h1_el. */
    public static function field(object $model, string $field): ?string
    {
        $value = $model->{$field.'_'.self::current()} ?? null;

        return filled($value) ? $value : ($model->{$field.'_el'} ?? null);
    }
}

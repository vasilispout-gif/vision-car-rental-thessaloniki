<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** English site: every route under /en runs with the "en" locale. */
class SetLocale
{
    public function handle(Request $request, Closure $next, string $locale = 'el')
    {
        app()->setLocale(in_array($locale, \App\Support\Locale::SUPPORTED, true) ? $locale : 'el');
        \Carbon\Carbon::setLocale(app()->getLocale());

        return $next($request);
    }
}

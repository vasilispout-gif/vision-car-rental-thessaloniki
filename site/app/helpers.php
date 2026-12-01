<?php

use App\Support\Locale;

if (! function_exists('lroute')) {
    /** route() in the language being shown ("/en/..." on the English site). */
    function lroute(string $name, mixed $params = []): string
    {
        return Locale::route($name, $params);
    }
}

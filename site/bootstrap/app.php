<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['active' => \App\Http\Middleware\EnsureUserIsActive::class, 'locale' => \App\Http\Middleware\SetLocale::class, 'canonical' => \App\Http\Middleware\CanonicalPage::class]);
        // Every web request starts in Greek; routes under /en switch to English (locale:en).
        $middleware->web(append: [\App\Http\Middleware\SetLocale::class]);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.schedule'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

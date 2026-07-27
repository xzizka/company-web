<?php

use App\Providers\AppServiceProvider;
use App\Providers\EventServiceProvider;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
        ]);
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
        $middleware->append(\App\Http\Middleware\PerformanceHeaders::class);
        $middleware->append(\App\Http\Middleware\TrackPageViews::class);
        $middleware->append(\App\Http\Middleware\ShareSeoData::class);

        $middleware->web(append: [
            \App\Http\Middleware\DetectLocale::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'api/marketing/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->withProviders([
        AppServiceProvider::class,
        EventServiceProvider::class,
    ])
    ->create();

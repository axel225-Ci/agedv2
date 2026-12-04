<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

// Enregistrement PSR-4 pour Telescope, Sentinel et Spatie Activitylog si présents dans vendor
spl_autoload_register(function ($class) {
    $prefixes = [
        'Laravel\\Telescope\\' => '/vendor/laravel/telescope/src/',
        'Laravel\\Sentinel\\' => '/vendor/laravel/sentinel/src/',
        'Spatie\\Activitylog\\' => '/vendor/spatie/laravel-activitylog/src/',
        'Spatie\\LaravelPackageTools\\' => '/vendor/spatie/laravel-package-tools/src/',
    ];

    foreach ($prefixes as $prefix => $dir) {
        if (str_starts_with($class, $prefix)) {
            $file = dirname(__DIR__) . $dir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (file_exists($file)) {
                require_once $file;
                return;
            }
        }
    }
});

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(\App\Http\Middleware\SecurityHeadersMiddleware::class);

        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'webhooks/*',
            'webhooks/payment',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();

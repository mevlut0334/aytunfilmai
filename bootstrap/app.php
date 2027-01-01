<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::group([], base_path('routes/admin.php'));
            Route::group([], base_path('routes/developer.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Sunucuda uygulamaya yalnızca ters vekil (Traefik, Nginx) üzerinden ulaşılır.
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'approved' => \App\Http\Middleware\EnsureApproved::class,
            'role' => \App\Http\Middleware\EnsureRole::class,
            'app.resolve' => \App\Http\Middleware\ResolveApp::class,
            'api.language' => \App\Http\Middleware\ResolveLanguage::class,
            'viewer' => \App\Http\Middleware\EnsureViewer::class,
        ]);

        $middleware->redirectUsersTo(
            fn (Request $request) => $request->user()?->isSuperAdmin() ? '/admin' : '/gelistirici'
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

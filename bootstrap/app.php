<?php

use App\Http\Middleware\AdministradorMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        /*
        |--------------------------------------------------------------------------
        | Proxies de confianza
        |--------------------------------------------------------------------------
        |
        | Railway funciona como proxy inverso. Con esta configuración Laravel
        | reconoce correctamente que las peticiones externas utilizan HTTPS.
        |
        */
        $middleware->trustProxies(at: '*');

        /*
        |--------------------------------------------------------------------------
        | Alias de middlewares
        |--------------------------------------------------------------------------
        |
        | Permite utilizar el middleware AdministradorMiddleware
        | mediante el nombre "admin" dentro de las rutas.
        |
        */
        $middleware->alias([
            'admin' => AdministradorMiddleware::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

    })
    ->create();
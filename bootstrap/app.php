<?php

use App\Http\Middleware\AdministradorMiddleware;
use App\Http\Middleware\VerificarJwtSql;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        /*
        |--------------------------------------------------------------------------
        | Proxies de confianza
        |--------------------------------------------------------------------------
        |
        | Render funciona como proxy inverso.
        | Esta configuración permite reconocer las peticiones HTTPS.
        |
        */
        $middleware->trustProxies(at: '*');

        /*
        |--------------------------------------------------------------------------
        | Alias de middlewares
        |--------------------------------------------------------------------------
        |
        | admin:
        | Protege las rutas administrativas existentes.
        |
        | jwt.sql:
        | Verifica tokens JWT y consulta al usuario en SQL.
        |
        */
        $middleware->alias([
            'admin' => AdministradorMiddleware::class,
            'jwt.sql' => VerificarJwtSql::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) =>
                $request->is('api/*') || $request->expectsJson(),
        );

    })
    ->create();

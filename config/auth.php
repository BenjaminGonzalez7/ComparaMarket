<?php

use App\Models\User;
use App\Models\UsuarioSql;

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | Mantenemos la autenticación web original de ComparaMarket.
    | El inicio de sesión actual seguirá utilizando MongoDB.
    |
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Conservamos el guard web basado en sesiones Laravel.
    | Más adelante incorporaremos la autenticación JWT para SQL.
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | Permitimos trabajar con usuarios de MongoDB y SQL
    | sin reemplazar el sistema de autenticación existente.
    |
    */

    'providers' => [

        /*
         * Usuarios actuales de MongoDB.
         *
         * Mantiene el funcionamiento original de ComparaMarket.
         */
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', User::class),
        ],

        /*
         * Usuarios almacenados en la base de datos SQL.
         *
         * Utiliza el modelo UsuarioSql y la tabla usuario.
         * Se utilizará posteriormente en la autenticación JWT.
         */
        'usuarios_sql' => [
            'driver' => 'eloquent',
            'model' => UsuarioSql::class,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    |
    | Conservamos la configuración original de recuperación
    | de contraseñas de Laravel.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env(
                'AUTH_PASSWORD_RESET_TOKEN_TABLE',
                'password_reset_tokens'
            ),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    |
    | Tiempo máximo de confirmación de contraseña:
    | 10800 segundos (3 horas).
    |
    */

    'password_timeout' => env(
        'AUTH_PASSWORD_TIMEOUT',
        10800
    ),

];

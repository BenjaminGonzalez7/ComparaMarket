<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Clave secreta para firmar los JWT
    |--------------------------------------------------------------------------
    |
    | Debe ser independiente de APP_KEY y mantenerse privada.
    | Se configurará mediante JWT_SECRET en el archivo .env.
    |
    */

    'secret' => env('JWT_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | Algoritmo de firma
    |--------------------------------------------------------------------------
    */

    'algorithm' => 'HS256',

    /*
    |--------------------------------------------------------------------------
    | Identificación del emisor y destinatario
    |--------------------------------------------------------------------------
    */

    'issuer' => env('JWT_ISSUER', 'comparamarket'),

    'audience' => env('JWT_AUDIENCE', 'comparamarket-api'),

    /*
    |--------------------------------------------------------------------------
    | Duración del token
    |--------------------------------------------------------------------------
    |
    | 900 segundos equivalen a 15 minutos.
    |
    */

    'ttl' => 900,

];

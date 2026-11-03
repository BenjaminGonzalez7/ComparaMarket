<?php

use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\SucursalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API pública de consulta (solo lectura, respuestas JSON)
|--------------------------------------------------------------------------
| Prefijo /api. Límite: 60 solicitudes por minuto por IP.
*/

Route::middleware('throttle:60,1')->group(function () {

    Route::get('/productos', [ProductoController::class, 'index'])
        ->name('api.productos.index');

    Route::get('/productos/{id}', [ProductoController::class, 'show'])
        ->name('api.productos.show');

    Route::get('/sucursales', [SucursalController::class, 'index'])
        ->name('api.sucursales.index');

});

<?php

use App\Http\Controllers\Api\AuthSqlController;
use App\Http\Controllers\Admin\SucursalController as AdminSucursalController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\SucursalController;
use App\Http\Controllers\Api\UsuarioSqlController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API pública de consulta
|--------------------------------------------------------------------------
|
| Conservamos las rutas originales de ComparaMarket.
| Son públicas, de solo lectura y tienen un límite de
| 60 solicitudes por minuto por IP.
|
*/

Route::middleware('throttle:60,1')->group(function () {

    Route::get('/productos', [ProductoController::class, 'index'])
        ->name('api.productos.index');

    Route::get('/productos/{id}', [ProductoController::class, 'show'])
        ->name('api.productos.show');

    Route::get('/sucursales', [SucursalController::class, 'index'])
        ->name('api.sucursales.index');

});

Route::prefix('admin/sucursales')->middleware(['web', 'auth', 'admin', 'throttle:60,1'])->group(function () {
    Route::post('/', [AdminSucursalController::class, 'store'])->name('api.admin.sucursales.store');
    Route::get('/{id}', [AdminSucursalController::class, 'show'])->name('api.admin.sucursales.show');
    Route::put('/{id}', [AdminSucursalController::class, 'update'])->name('api.admin.sucursales.update');
    Route::delete('/{id}', [AdminSucursalController::class, 'destroy'])->name('api.admin.sucursales.destroy');
});

/*
|--------------------------------------------------------------------------
| Autenticación JWT mediante SQL
|--------------------------------------------------------------------------
|
| Utilizamos el modelo UsuarioSql, conectado a SQLite
| durante el desarrollo y posteriormente a PostgreSQL.
|
| No modificamos la autenticación web de MongoDB.
|
*/

// Inicio de sesión SQL y generación de JWT.
Route::post('/auth/sql/login', [AuthSqlController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('api.auth.sql.login');

/*
|--------------------------------------------------------------------------
| Rutas protegidas mediante JWT
|--------------------------------------------------------------------------
|
| El middleware jwt.sql:
|
| - Verifica la firma del token.
| - Comprueba su vencimiento.
| - Valida emisor y destinatario.
| - Consulta nuevamente al usuario en SQL.
| - Comprueba que tenga un rol asociado.
|
*/

Route::middleware(['jwt.sql', 'throttle:60,1'])
    ->group(function () {

        // Consultar el usuario SQL autenticado.
        Route::get('/auth/sql/me', function (Request $request): JsonResponse {

            $usuario = $request->attributes->get('usuario_sql');

            return response()->json([
                'id_usuario' => $usuario->id_usuario,
                'correo' => $usuario->correo,
                'rol' => $usuario->rol?->nombre,
            ])->header('Cache-Control', 'no-store');

        })->name('api.auth.sql.me');

    });

Route::prefix('sql')->middleware(['jwt.sql:administrador', 'throttle:60,1'])->group(function () {
    Route::resource('usuarios', UsuarioSqlController::class)
        ->parameters(['usuarios' => 'id'])
        ->only(['index', 'store', 'show', 'update', 'destroy']);
});

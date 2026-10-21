<?php

use App\Http\Controllers\Admin\ProductoController as AdminProductoController;
use App\Http\Controllers\Admin\SucursalController as AdminSucursalController;
use App\Http\Controllers\PrecioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\SucursalController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Página principal
|--------------------------------------------------------------------------
*/

Route::view('/', 'welcome')->name('home');


/*
|--------------------------------------------------------------------------
| Rutas para usuarios autenticados
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Inicio
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [ProductoController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Productos
    |--------------------------------------------------------------------------
    */

    Route::get('/productos', [ProductoController::class, 'productos'])
        ->name('productos.index');


    /*
    |--------------------------------------------------------------------------
    | Detalle y comparación de precios
    |--------------------------------------------------------------------------
    */

    Route::get('/productos/{id}', [ProductoController::class, 'show'])
        ->name('productos.show');


    /*
    |--------------------------------------------------------------------------
    | Historial de precios
    |--------------------------------------------------------------------------
    */

    Route::get('/productos/{id}/historial', [ProductoController::class, 'historial'])
        ->name('productos.historial');


    /*
    |--------------------------------------------------------------------------
    | Registrar nuevo precio
    |--------------------------------------------------------------------------
    */

    Route::post('/productos/{id}/precios', [PrecioController::class, 'store'])
        ->name('productos.precios.store');


    /*
    |--------------------------------------------------------------------------
    | Consultar sucursales
    |--------------------------------------------------------------------------
    */

    Route::get('/sucursales', [SucursalController::class, 'index'])
        ->name('sucursales.index');

});


/*
|--------------------------------------------------------------------------
| Rutas exclusivas para administradores
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Administración de productos
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/productos',
        [AdminProductoController::class, 'index']
    )->name('admin.productos.index');


    Route::get(
        '/admin/productos/crear',
        [AdminProductoController::class, 'create']
    )->name('admin.productos.create');


    Route::post(
        '/admin/productos',
        [AdminProductoController::class, 'store']
    )->name('admin.productos.store');


    Route::get(
        '/admin/productos/{id}/editar',
        [AdminProductoController::class, 'edit']
    )->name('admin.productos.edit');


    Route::put(
        '/admin/productos/{id}',
        [AdminProductoController::class, 'update']
    )->name('admin.productos.update');


    Route::patch(
        '/admin/productos/{id}/estado',
        [AdminProductoController::class, 'cambiarEstado']
    )->name('admin.productos.estado');


    /*
    |--------------------------------------------------------------------------
    | Administración de sucursales
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/sucursales',
        [AdminSucursalController::class, 'index']
    )->name('admin.sucursales.index');


    Route::get(
        '/admin/sucursales/crear',
        [AdminSucursalController::class, 'create']
    )->name('admin.sucursales.create');


    Route::post(
        '/admin/sucursales',
        [AdminSucursalController::class, 'store']
    )->name('admin.sucursales.store');


    Route::get(
        '/admin/sucursales/{id}/editar',
        [AdminSucursalController::class, 'edit']
    )->name('admin.sucursales.edit');


    Route::put(
        '/admin/sucursales/{id}',
        [AdminSucursalController::class, 'update']
    )->name('admin.sucursales.update');


    Route::patch(
        '/admin/sucursales/{id}/estado',
        [AdminSucursalController::class, 'cambiarEstado']
    )->name('admin.sucursales.estado');

});


/*
|--------------------------------------------------------------------------
| Configuración de usuario
|--------------------------------------------------------------------------
*/

require __DIR__.'/settings.php';
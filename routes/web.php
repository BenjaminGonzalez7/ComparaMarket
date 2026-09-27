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
    | Dashboard - Listado y búsqueda de productos
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [ProductoController::class, 'index'])
        ->name('dashboard');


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
    | Prueba de acceso de administrador
    |--------------------------------------------------------------------------
    |
    | Esta ruta sigue siendo temporal.
    |
    */
   


    /*
    |--------------------------------------------------------------------------
    | Administración de productos - Listado
    |--------------------------------------------------------------------------
    */
    Route::get(
        '/admin/productos',
        [AdminProductoController::class, 'index']
    )->name('admin.productos.index');


    /*
    |--------------------------------------------------------------------------
    | Administración de productos - Formulario de creación
    |--------------------------------------------------------------------------
    */
    Route::get(
        '/admin/productos/crear',
        [AdminProductoController::class, 'create']
    )->name('admin.productos.create');


    /*
    |--------------------------------------------------------------------------
    | Administración de productos - Guardar nuevo producto
    |--------------------------------------------------------------------------
    */
    Route::post(
        '/admin/productos',
        [AdminProductoController::class, 'store']
    )->name('admin.productos.store');


    /*
    |--------------------------------------------------------------------------
    | Administración de productos - Formulario de edición
    |--------------------------------------------------------------------------
    */
    Route::get(
        '/admin/productos/{id}/editar',
        [AdminProductoController::class, 'edit']
    )->name('admin.productos.edit');


    /*
    |--------------------------------------------------------------------------
    | Administración de productos - Actualizar producto
    |--------------------------------------------------------------------------
    */
    Route::put(
        '/admin/productos/{id}',
        [AdminProductoController::class, 'update']
    )->name('admin.productos.update');


    /*
    |--------------------------------------------------------------------------
    | Administración de productos - Activar / desactivar
    |--------------------------------------------------------------------------
    */
    Route::patch(
        '/admin/productos/{id}/estado',
        [AdminProductoController::class, 'cambiarEstado']
    )->name('admin.productos.estado');


    /*
    |--------------------------------------------------------------------------
    | Administración de sucursales - Listado
    |--------------------------------------------------------------------------
    */
    Route::get(
        '/admin/sucursales',
        [AdminSucursalController::class, 'index']
    )->name('admin.sucursales.index');


    /*
    |--------------------------------------------------------------------------
    | Administración de sucursales - Formulario de creación
    |--------------------------------------------------------------------------
    */
    Route::get(
        '/admin/sucursales/crear',
        [AdminSucursalController::class, 'create']
    )->name('admin.sucursales.create');


    /*
    |--------------------------------------------------------------------------
    | Administración de sucursales - Guardar nueva sucursal
    |--------------------------------------------------------------------------
    */
    Route::post(
        '/admin/sucursales',
        [AdminSucursalController::class, 'store']
    )->name('admin.sucursales.store');


    /*
    |--------------------------------------------------------------------------
    | Administración de sucursales - Formulario de edición
    |--------------------------------------------------------------------------
    */
    Route::get(
        '/admin/sucursales/{id}/editar',
        [AdminSucursalController::class, 'edit']
    )->name('admin.sucursales.edit');


    /*
    |--------------------------------------------------------------------------
    | Administración de sucursales - Actualizar sucursal
    |--------------------------------------------------------------------------
    */
    Route::put(
        '/admin/sucursales/{id}',
        [AdminSucursalController::class, 'update']
    )->name('admin.sucursales.update');


    /*
    |--------------------------------------------------------------------------
    | Administración de sucursales - Activar / desactivar
    |--------------------------------------------------------------------------
    */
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
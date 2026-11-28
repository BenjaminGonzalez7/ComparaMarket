<?php

use App\Http\Controllers\Admin\ProductoController as AdminProductoController;
use App\Http\Controllers\Admin\SucursalController as AdminSucursalController;
use App\Http\Controllers\PrecioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\SucursalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Página principal pública
|--------------------------------------------------------------------------
| Pantalla de bienvenida de ComparaMarket.
| Presenta la aplicación y permite acceder a productos
| y sucursales sin necesidad de iniciar sesión.
*/

Route::view('/', 'landing')->name('home');


/*
|--------------------------------------------------------------------------
| Consultas públicas
|--------------------------------------------------------------------------
| Los visitantes pueden consultar productos,
| sucursales, comparaciones e historiales
| sin iniciar sesión.
*/

/*
 * Dashboard original.
 * Se conserva para mantener compatibilidad
 * con las funcionalidades y enlaces existentes.
 */
Route::get('/dashboard', [ProductoController::class, 'index'])
    ->name('dashboard');

/*
 * Listado y búsqueda de productos.
 */
Route::get('/productos', [ProductoController::class, 'productos'])
    ->name('productos.index');

/*
 * Historial de precios de un producto.
 */
Route::get('/productos/{id}/historial', [ProductoController::class, 'historial'])
    ->name('productos.historial');

/*
 * Detalle y comparación de precios de un producto.
 */
Route::get('/productos/{id}', [ProductoController::class, 'show'])
    ->name('productos.show');

/*
 * Listado público de sucursales.
 */
Route::get('/sucursales', [SucursalController::class, 'index'])
    ->name('sucursales.index');


/*
|--------------------------------------------------------------------------
| Funciones para usuarios autenticados
|--------------------------------------------------------------------------
| El visitante puede navegar libremente.
| La autenticación es obligatoria al guardar
| un nuevo registro de precio.
*/

Route::middleware(['auth'])->group(function () {

    Route::post(
        '/productos/{id}/precios',
        [PrecioController::class, 'store']
    )->middleware('throttle:registro-precios')->name('productos.precios.store');

});


/*
|--------------------------------------------------------------------------
| Funciones exclusivas para administradores
|--------------------------------------------------------------------------
| Solo los usuarios autenticados con permisos
| administrativos pueden gestionar productos
| y sucursales.
*/

Route::middleware(['auth', 'admin'])->group(function () {

    /*
     * Administración de productos.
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
     * Administración de sucursales.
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

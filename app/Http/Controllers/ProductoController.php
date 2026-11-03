<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Sucursal;
use App\Models\Precio;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Inicio / Dashboard
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $productos = Producto::where('activo', true)
            ->when($buscar, function ($query, $buscar) {

                $query->where(function ($query) use ($buscar) {

                    $query->where('nombre', 'like', '%' . $buscar . '%')
                        ->orWhere('marca', 'like', '%' . $buscar . '%')
                        ->orWhere('codigo_barra', 'like', '%' . $buscar . '%');

                });

            })
            ->orderBy('nombre')
            ->get();

        return view('dashboard', [
            'productos' => $productos,
            'buscar' => $buscar,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Listado de productos
    |--------------------------------------------------------------------------
    */
    public function productos(Request $request)
    {
        $buscar = $request->input('buscar');

        $productos = Producto::where('activo', true)
            ->when($buscar, function ($query, $buscar) {

                $query->where(function ($query) use ($buscar) {

                    $query->where('nombre', 'like', '%' . $buscar . '%')
                        ->orWhere('marca', 'like', '%' . $buscar . '%')
                        ->orWhere('codigo_barra', 'like', '%' . $buscar . '%');

                });

            })
            ->orderBy('nombre')
            ->get();

        return view('productos.index', [
            'productos' => $productos,
            'buscar' => $buscar,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Detalle y comparación de precios
    |--------------------------------------------------------------------------
    */

public function show($id)
{
    /*
    |--------------------------------------------------------------------------
    | Buscar producto por su identificador real de MongoDB
    |--------------------------------------------------------------------------
    */

    // Los ObjectId deben conservarse como cadenas.
    // También mantenemos compatibilidad con IDs numéricos antiguos.
    $productoId = preg_match('/^[a-f0-9]{24}$/i', (string) $id)
        ? (string) $id
        : (ctype_digit((string) $id) ? (int) $id : $id);

    $producto = Producto::findOrFail($productoId);

    /*
    |--------------------------------------------------------------------------
    | Obtener los precios registrados del producto
    |--------------------------------------------------------------------------
    */

    $precios = Precio::where('producto_id', $productoId)
        ->get();

    /*
    |--------------------------------------------------------------------------
    | Obtener el precio más reciente por sucursal
    |--------------------------------------------------------------------------
    */

    $preciosVigentes = $precios
        ->groupBy(function ($precio) {

            $sucursal = $precio->sucursal ?? [];

            return $sucursal['_id']
                ?? $sucursal['id']
                ?? 'sin-sucursal-' . $precio->getKey();

        })
        ->map(function ($preciosSucursal) {

            return $preciosSucursal
                ->sortByDesc(function ($precio) {
                    return $precio->fecha_hora;
                })
                ->first();

        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | Calcular el menor precio vigente
    |--------------------------------------------------------------------------
    */

    $menorPrecio = $preciosVigentes->min('valor');

    /*
    |--------------------------------------------------------------------------
    | Obtener las sucursales activas
    |--------------------------------------------------------------------------
    */

    $sucursales = Sucursal::where('activo', true)
        ->orderBy('nombre')
        ->get();

    /*
    |--------------------------------------------------------------------------
    | Mostrar detalle del producto
    |--------------------------------------------------------------------------
    */

    return view('productos.show', [
        'producto' => $producto,
        'preciosVigentes' => $preciosVigentes,
        'menorPrecio' => $menorPrecio,
        'sucursales' => $sucursales,
    ]);
}


    /*
    |--------------------------------------------------------------------------
    | Historial de precios
    |--------------------------------------------------------------------------
    */
    public function historial($id)
    {
        $id = (int) $id;

        $producto = Producto::findOrFail($id);

        /*
         * Obtenemos todos los registros históricos
         * del producto, ordenados por fecha.
         */
        $historial = Precio::where('producto_id', $id)
            ->orderByDesc('fecha_hora')
            ->orderByDesc('_id')
            ->get();

        return view('productos.historial', [
            'producto' => $producto,
            'historial' => $historial,
        ]);
    }
}

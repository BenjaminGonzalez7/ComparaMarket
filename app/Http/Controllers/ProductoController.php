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
        $id = (int) $id;

        $producto = Producto::findOrFail($id);

        /*
         * Obtenemos todos los precios registrados
         * para este producto.
         */
        $precios = Precio::where('producto_id', $id)
            ->get();

        /*
         * Obtenemos el precio más reciente
         * registrado en cada sucursal.
         *
         * Los documentos actuales utilizan
         * sucursal._id como identificador.
         *
         * También aceptamos sucursal.id para
         * mantener compatibilidad con registros
         * antiguos.
         */
        $preciosVigentes = $precios
            ->groupBy(function ($precio) {

                $sucursal = $precio->sucursal ?? [];

                return $sucursal['_id']
                    ?? $sucursal['id']
                    ?? 'sin-sucursal-' . $precio->getKey();

            })
            ->map(function ($preciosSucursal) {

                /*
                 * Conservamos el registro más reciente
                 * de cada sucursal.
                 */
                return $preciosSucursal
                    ->sortByDesc(function ($precio) {
                        return $precio->fecha_hora;
                    })
                    ->first();

            })
            ->values();

        /*
         * Calculamos el menor precio vigente.
         */
        $menorPrecio = $preciosVigentes->min('valor');

        /*
         * Obtenemos las sucursales activas.
         */
        $sucursales = Sucursal::where('activo', true)
            ->orderBy('nombre')
            ->get();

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

<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Sucursal;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Listado y búsqueda de productos
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $productos = Producto::with('categoria')
            ->where('activo', true)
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
    | Detalle y comparación de precios
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $producto = Producto::with([
            'categoria',
            'precios.sucursal',
        ])->findOrFail($id);


        /*
         * Obtenemos el precio más reciente
         * registrado en cada sucursal.
         */
        $preciosVigentes = $producto->precios
            ->groupBy('id_sucursal')
            ->map(function ($preciosSucursal) {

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
        $producto = Producto::with('categoria')
            ->findOrFail($id);


        /*
         * Obtenemos todos los registros históricos
         * del producto.
         */
        $historial = $producto->precios()
            ->with([
                'sucursal',
                'usuario',
            ])
            ->orderByDesc('fecha_hora')
            ->orderByDesc('id_precio')
            ->get();


        return view('productos.historial', [
            'producto' => $producto,
            'historial' => $historial,
        ]);
    }
}
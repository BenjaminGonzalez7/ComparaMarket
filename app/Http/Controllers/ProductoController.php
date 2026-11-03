<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Sucursal;
use App\Models\Precio;
use Illuminate\Http\Request;
use MongoDB\BSON\ObjectId;

class ProductoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Buscar producto por su identificador real de MongoDB
    |--------------------------------------------------------------------------
    |
    | Compatible con identificadores numericos y ObjectId.
    | Evitamos findOrFail porque el modelo Producto utiliza
    | keyType string y algunos documentos tienen _id numerico.
    |
    */

    private function obtenerProductoId($id)
    {
        $id = (string) $id;

        if (preg_match('/^[a-f0-9]{24}$/i', $id)) {
            return new ObjectId($id);
        }

        if (ctype_digit($id)) {
            return (int) $id;
        }

        abort(404);
    }

    private function buscarProducto($id): Producto
    {
        $productoId = $this->obtenerProductoId($id);

        $producto = Producto::where('_id', $productoId)->first();

        if (!$producto) {
            abort(404);
        }

        return $producto;
    }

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
    | Detalle y comparacion de precios
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        /*
         * Buscar el producto utilizando el tipo de
         * identificador correspondiente en MongoDB.
         */

        $productoId = $this->obtenerProductoId($id);

        $producto = $this->buscarProducto($id);

        /*
         * Obtener los precios registrados del producto.
         */

        $precios = Precio::where('producto_id', $productoId)
            ->get();

        /*
         * Obtener el precio mas reciente por sucursal.
         */

        $preciosVigentes = $precios
            ->groupBy(function ($precio) {

                $sucursal = $precio->sucursal ?? [];

                return (string) (
                    $sucursal['_id']
                    ?? $sucursal['id']
                    ?? 'sin-sucursal-' . $precio->getKey()
                );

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
         * Calcular el menor precio vigente.
         */

        $menorPrecio = $preciosVigentes->min('valor');

        /*
         * Obtener las sucursales activas.
         */

        $sucursales = Sucursal::where('activo', true)
            ->orderBy('nombre')
            ->get();

        /*
         * Mostrar detalle del producto.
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
        /*
         * Compatible con identificadores numericos
         * y ObjectId de MongoDB.
         */

        $productoId = $this->obtenerProductoId($id);

        $producto = $this->buscarProducto($id);

        /*
         * Obtener todos los registros historicos
         * del producto ordenados por fecha.
         */

        $historial = Precio::where('producto_id', $productoId)
            ->orderByDesc('fecha_hora')
            ->orderByDesc('_id')
            ->get();

        return view('productos.historial', [
            'producto' => $producto,
            'historial' => $historial,
        ]);
    }
}

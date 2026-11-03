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
    | keyType string y algunos documentos pueden tener _id numerico.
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
    | Obtener identificador de sucursal desde un registro de precio
    |--------------------------------------------------------------------------
    |
    | Los precios contienen una copia embebida de la sucursal.
    | Admitimos tanto sucursal._id como sucursal.id.
    |
    */

    private function obtenerSucursalId($precio): ?string
    {
        $sucursal = $precio->sucursal ?? [];

        $id = data_get($sucursal, '_id')
            ?? data_get($sucursal, 'id');

        if ($id === null) {
            return null;
        }

        return (string) $id;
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

                    $query->where(
                        'nombre',
                        'like',
                        '%' . $buscar . '%'
                    )
                    ->orWhere(
                        'marca',
                        'like',
                        '%' . $buscar . '%'
                    )
                    ->orWhere(
                        'codigo_barra',
                        'like',
                        '%' . $buscar . '%'
                    );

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

                    $query->where(
                        'nombre',
                        'like',
                        '%' . $buscar . '%'
                    )
                    ->orWhere(
                        'marca',
                        'like',
                        '%' . $buscar . '%'
                    )
                    ->orWhere(
                        'codigo_barra',
                        'like',
                        '%' . $buscar . '%'
                    );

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
        $productoId = $this->obtenerProductoId($id);

        $producto = $this->buscarProducto($id);

        /*
         * Obtener todos los precios registrados del producto.
         */

        $precios = Precio::where(
            'producto_id',
            $productoId
        )->get();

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
         * Obtener sucursales activas.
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
    | Historial de precios con filtro por sucursal
    |--------------------------------------------------------------------------
    |
    | RF08:
    | Permitir consultar los precios historicos de un producto
    | en una sucursal determinada.
    |
    | Sin filtro:
    | Se muestran los registros de todas las sucursales.
    |
    | Con filtro:
    | Se muestran solamente los registros de la sucursal elegida.
    |
    */

    public function historial(Request $request, $id)
    {
        $productoId = $this->obtenerProductoId($id);

        $producto = $this->buscarProducto($id);

        /*
         * Validar el identificador recibido desde el formulario.
         */

        $datos = $request->validate([
            'sucursal' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $sucursalSeleccionada = (string) (
            $datos['sucursal'] ?? ''
        );

        /*
         * Obtener todos los precios del producto.
         *
         * Conservamos los registros originales de MongoDB.
         */

        $historialCompleto = Precio::where(
            'producto_id',
            $productoId
        )
            ->orderByDesc('fecha_hora')
            ->orderByDesc('_id')
            ->get();

        /*
         * Construir las opciones del selector utilizando
         * las sucursales presentes en el historial real.
         *
         * Esto permite consultar incluso registros de
         * sucursales que actualmente estan desactivadas.
         */

        $sucursalesHistorial = $historialCompleto
            ->map(function ($precio) {

                $idSucursal = $this->obtenerSucursalId($precio);

                if ($idSucursal === null) {
                    return null;
                }

                $sucursal = $precio->sucursal ?? [];

                $nombre = data_get($sucursal, 'nombre');

                if (!$nombre) {
                    $nombre = 'Sucursal ' . $idSucursal;
                }

                return [
                    'id' => $idSucursal,
                    'nombre' => (string) $nombre,
                ];

            })
            ->filter()
            ->unique('id')
            ->sortBy('nombre')
            ->values();

        /*
         * Aplicar el filtro por sucursal cuando corresponda.
         *
         * La comparacion por string permite manejar
         * identificadores numericos embebidos sin
         * problemas de conversion de tipos.
         */

        if ($sucursalSeleccionada !== '') {

            $historial = $historialCompleto
                ->filter(function ($precio) use ($sucursalSeleccionada) {

                    return $this->obtenerSucursalId($precio)
                        === $sucursalSeleccionada;

                })
                ->values();

        } else {

            $historial = $historialCompleto;

        }

        /*
         * Enviar el historial filtrado y las opciones
         * a la vista Blade.
         */

        return view('productos.historial', [
            'producto' => $producto,
            'historial' => $historial,
            'sucursalesHistorial' => $sucursalesHistorial,
            'sucursalSeleccionada' => $sucursalSeleccionada,
        ]);
    }
}

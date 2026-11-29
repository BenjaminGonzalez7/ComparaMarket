<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Sucursal;
use App\Services\ComparacionPrecios;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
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

    public function show(string $id, ComparacionPrecios $comparacion)
    {
        $producto = $comparacion->producto($id);

        abort_unless(($producto['activo'] ?? false) === true, 404);

        $sucursales = Sucursal::where('activo', true)
            ->orderBy('nombre')
            ->get()
            ->filter(fn (Sucursal $sucursal) => is_int($sucursal->getKey()));

        return view('productos.show', [
            'producto' => Producto::hydrate([$producto])->first(),
            'preciosOrdenados' => $comparacion->paraProducto($producto),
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

    public function historial(Request $request, string $id, ComparacionPrecios $comparacion)
    {
        $producto = $comparacion->producto($id);

        abort_if($producto === null, 404);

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

        $historialCompleto = collect($comparacion->reportes($producto))
            ->map(function (array $reporte) {
                $reporte['fecha_hora'] = ComparacionPrecios::fecha($reporte['fecha_hora'] ?? null);
                $reporte['valor'] = (float) (string) ($reporte['valor'] ?? 0);

                return (object) $reporte;
            })
            ->sortByDesc('fecha_hora');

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
            'producto' => Producto::hydrate([$producto])->first(),
            'historial' => $historial,
            'sucursalesHistorial' => $sucursalesHistorial,
            'sucursalSeleccionada' => $sucursalSeleccionada,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Sucursal;
use App\Services\ComparacionPrecios;
use App\Services\HistorialPrecios;
use App\Services\ListadoCatalogo;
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
        return $this->listado($request, 'dashboard');
    }

    public function productos(Request $request)
    {
        return $this->listado($request, 'productos.index');
    }

    private function listado(Request $request, string $vista)
    {
        $filtros = ListadoCatalogo::filtros($request);
        $productos = ListadoCatalogo::consultar(Producto::where('activo', true), ListadoCatalogo::PRODUCTOS, $filtros)
            ->paginate(ListadoCatalogo::POR_PAGINA)
            ->appends($filtros);

        return view($vista, ['productos' => $productos, 'buscar' => $filtros['buscar'] ?? null]);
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

    public function historial(Request $request, string $id, ComparacionPrecios $comparacion, HistorialPrecios $historial)
    {
        $producto = $comparacion->producto($id);
        abort_if($producto === null, 404);

        return view('productos.historial', [
            'producto' => Producto::hydrate([$producto])->first(),
            ...$historial->consultar($request, $comparacion->referenciasProducto($producto)),
        ]);
    }
}

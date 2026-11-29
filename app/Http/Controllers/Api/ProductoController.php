<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Services\ComparacionPrecios;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /*
     * GET /api/productos?buscar=leche
     * Lista los productos activos y permite buscar por
     * nombre, marca o código de barras.
     */
    public function index(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
        ]);

        $buscar = $datos['buscar'] ?? null;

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

        return response()->json([
            'data' => $productos->map(fn ($p) => $this->formatearProducto($p))->values(),
            'total' => $productos->count(),
        ]);
    }

    /*
     * GET /api/productos/{id}
     * Detalle del producto con el último precio por sucursal
     * y el menor precio vigente.
     */
    public function show(string $id, ComparacionPrecios $comparacion): JsonResponse
    {
        $producto = $comparacion->producto($id);

        if (($producto['activo'] ?? false) !== true) {
            return response()->json(['message' => 'Producto no encontrado.'], 404);
        }

        $precios = $comparacion->paraProducto($producto);
        $menor = $precios->first()?->valor;

        return response()->json([
            'data' => array_merge($this->formatearProducto(Producto::hydrate([$producto])->first()), [
                'menor_precio' => $menor,
                'precios' => $precios->map(fn ($precio) => [
                    'sucursal' => $precio->sucursal['nombre'] ?? null,
                    'comuna' => $precio->sucursal['comuna'] ?? null,
                    'valor' => $precio->valor,
                    'fecha_hora' => $precio->fecha_hora?->toIso8601String(),
                    'es_menor' => $precio->valor === $menor,
                    'antiguedad' => $precio->antiguedad,
                ])->values(),
            ]),
        ]);
    }

    private function formatearProducto(Producto $producto): array
    {
        return [
            'id' => (string) $producto->getKey(),
            'codigo_barra' => $producto->codigo_barra,
            'nombre' => $producto->nombre,
            'marca' => $producto->marca,
            'categoria' => data_get($producto->categoria, 'nombre'),
        ];
    }
}

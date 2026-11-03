<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Precio;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use MongoDB\BSON\ObjectId;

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
    public function show(string $id): JsonResponse
    {
        if (preg_match('/^[a-f0-9]{24}$/i', $id)) {
            $productoId = new ObjectId($id);
        } elseif (ctype_digit($id)) {
            $productoId = (int) $id;
        } else {
            return response()->json(['message' => 'Identificador de producto no válido.'], 404);
        }

        $producto = Producto::where('_id', $productoId)
            ->where('activo', true)
            ->first();

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado.'], 404);
        }

        $vigentes = Precio::where('producto_id', $productoId)
            ->get()
            ->groupBy(fn ($precio) => (string) (
                data_get($precio->sucursal, '_id')
                ?? data_get($precio->sucursal, 'id')
                ?? 'sin-sucursal-' . $precio->getKey()
            ))
            ->map(fn ($precios) => $precios->sortByDesc('fecha_hora')->first())
            ->values();

        $menor = $vigentes->min('valor');

        return response()->json([
            'data' => array_merge($this->formatearProducto($producto), [
                'menor_precio' => $menor !== null ? (float) $menor : null,
                'precios' => $vigentes->map(fn ($precio) => [
                    'sucursal' => data_get($precio->sucursal, 'nombre'),
                    'comuna' => data_get($precio->sucursal, 'comuna'),
                    'valor' => (float) $precio->valor,
                    'fecha_hora' => optional($precio->fecha_hora)->toIso8601String(),
                    'es_menor' => $menor !== null && (float) $precio->valor === (float) $menor,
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

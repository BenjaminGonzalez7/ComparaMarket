<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sucursal;
use Illuminate\Http\JsonResponse;

class SucursalController extends Controller
{
    /*
     * GET /api/sucursales
     * Lista las sucursales activas con su cadena.
     */
    public function index(): JsonResponse
    {
        $sucursales = Sucursal::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return response()->json([
            'data' => $sucursales->map(fn ($s) => [
                'id' => (int) $s->getKey(),
                'nombre' => $s->nombre,
                'cadena' => data_get($s->cadena, 'nombre'),
                'direccion' => $s->direccion,
                'comuna' => $s->comuna,
            ])->values(),
            'total' => $sucursales->count(),
        ]);
    }
}

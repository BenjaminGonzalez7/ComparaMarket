<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sucursal;
use App\Services\IdentificadoresCatalogo;
use MongoDB\BSON\Int64;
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
            'data' => $sucursales->map(function (Sucursal $s) {
                $id = IdentificadoresCatalogo::original($s);

                return [
                    'id' => is_int($id) ? $id : ($id instanceof Int64 ? (int) (string) $id : (string) $id),
                    'nombre' => $s->nombre,
                    'cadena' => data_get($s->cadena, 'nombre'),
                    'direccion' => $s->direccion,
                    'comuna' => $s->comuna,
                ];
            })->values(),
            'total' => $sucursales->count(),
        ]);
    }
}

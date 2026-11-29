<?php

namespace App\Http\Controllers;

use App\Models\Sucursal;
use App\Services\ListadoCatalogo;

class SucursalController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Listado de sucursales
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        /*
         * Obtenemos solamente las sucursales activas
         * y las ordenamos por nombre.
         */
        $sucursales = Sucursal::where('activo', true)
            ->orderBy('nombre')->orderBy('_id')
            ->paginate(ListadoCatalogo::POR_PAGINA);


        /*
         * Enviamos las sucursales a la vista.
         *
         * La vista todavía no la hemos creado;
         * la crearemos en el siguiente paso.
         */
        return view('sucursales.index', [
            'sucursales' => $sucursales,
        ]);
    }
}

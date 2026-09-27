<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sucursal;
use Illuminate\Http\Request;

class SucursalController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Listado administrativo de sucursales
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $sucursales = Sucursal::orderBy('nombre')
            ->get();

        return view('admin.sucursales.index', [
            'sucursales' => $sucursales,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Formulario para crear una sucursal
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('admin.sucursales.create');
    }


    /*
    |--------------------------------------------------------------------------
    | Guardar nueva sucursal
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:150',
            ],
            'direccion' => [
                'required',
                'string',
                'max:255',
            ],
            'comuna' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $datos['activo'] = true;

        Sucursal::create($datos);

        return redirect()
            ->route('admin.sucursales.index')
            ->with(
                'success',
                'Sucursal registrada correctamente.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Formulario para editar una sucursal
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $sucursal = Sucursal::findOrFail($id);

        return view('admin.sucursales.edit', [
            'sucursal' => $sucursal,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Actualizar una sucursal
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $sucursal = Sucursal::findOrFail($id);

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:150',
            ],
            'direccion' => [
                'required',
                'string',
                'max:255',
            ],
            'comuna' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $sucursal->update($datos);

        return redirect()
            ->route('admin.sucursales.index')
            ->with(
                'success',
                'Sucursal actualizada correctamente.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Activar / desactivar una sucursal
    |--------------------------------------------------------------------------
    */
    public function cambiarEstado($id)
    {
        $sucursal = Sucursal::findOrFail($id);

        /*
         * Invertimos el estado actual.
         *
         * true  -> false
         * false -> true
         */
        $sucursal->activo = !$sucursal->activo;

        $sucursal->save();

        $mensaje = $sucursal->activo
            ? 'Sucursal activada correctamente.'
            : 'Sucursal desactivada correctamente.';

        return redirect()
            ->route('admin.sucursales.index')
            ->with('success', $mensaje);
    }
}
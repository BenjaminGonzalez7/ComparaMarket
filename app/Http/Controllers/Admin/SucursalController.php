<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use MongoDB\Operation\FindOneAndUpdate;

class SucursalController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Buscar una sucursal por su ID
    |--------------------------------------------------------------------------
    |
    | Permite buscar identificadores numéricos
    | y ObjectId antiguos de MongoDB.
    |
    */
    private function buscarSucursal($id)
    {
        if (ctype_digit((string) $id)) {
            $sucursal = Sucursal::where(
                '_id',
                (int) $id
            )->first();

            if ($sucursal) {
                return $sucursal;
            }
        }

        return Sucursal::findOrFail($id);
    }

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
    | Guardar nueva sucursal con ID numérico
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

        /*
         * Incrementamos el contador de manera atómica.
         *
         * El contador debe existir previamente
         * en la colección "contadores".
         */
        $contador = DB::connection('mongodb')
            ->getCollection('contadores')
            ->findOneAndUpdate(
                ['_id' => 'sucursales'],
                ['$inc' => ['secuencia' => 1]],
                [
                    'returnDocument' =>
                        FindOneAndUpdate::RETURN_DOCUMENT_AFTER,
                ]
            );

        if ($contador === null) {
            throw new \RuntimeException(
                'No existe el contador de sucursales.'
            );
        }

        /*
         * Asignamos el nuevo identificador numérico.
         */
        $datos['_id'] = (int) $contador['secuencia'];

        /*
         * Toda sucursal nueva comienza activa.
         */
        $datos['activo'] = true;

        /*
         * Guardamos la nueva sucursal.
         */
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
        $sucursal = $this->buscarSucursal($id);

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
        $sucursal = $this->buscarSucursal($id);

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
    | Activar o desactivar una sucursal
    |--------------------------------------------------------------------------
    */
    public function cambiarEstado($id)
    {
        $sucursal = $this->buscarSucursal($id);

        /*
         * Invertimos el estado actual.
         */
        $sucursal->activo = !$sucursal->activo;

        $sucursal->save();

        $mensaje = $sucursal->activo
            ? 'Sucursal activada correctamente.'
            : 'Sucursal desactivada correctamente.';

        return redirect()
            ->route('admin.sucursales.index')
            ->with(
                'success',
                $mensaje
            );
    }
}

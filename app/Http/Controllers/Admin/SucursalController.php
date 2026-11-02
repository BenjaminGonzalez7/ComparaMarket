<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use MongoDB\Operation\FindOneAndUpdate;

class SucursalController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Catálogo de cadenas de supermercados
    |--------------------------------------------------------------------------
    |
    | Se utilizarán identificadores fijos para
    | mantener una estructura consistente.
    |
    */
    private const CADENAS = [
        1 => 'Líder',
        2 => 'Jumbo',
        3 => 'Santa Isabel',
    ];

    /*
    |--------------------------------------------------------------------------
    | Buscar una sucursal por su identificador
    |--------------------------------------------------------------------------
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
    | Obtener los datos de la cadena seleccionada
    |--------------------------------------------------------------------------
    */
    private function obtenerCadena(int $id): array
    {
        return [
            '_id' => $id,
            'nombre' => self::CADENAS[$id],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Listado administrativo de sucursales
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $sucursales = Sucursal::orderBy('nombre')->get();

        return view('admin.sucursales.index', [
            'sucursales' => $sucursales,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Formulario de creación
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('admin.sucursales.create', [
            'cadenas' => self::CADENAS,
        ]);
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
            'cadena_id' => [
                'required',
                'integer',
                Rule::in(array_keys(self::CADENAS)),
            ],
        ]);

        /*
         * Convertir el identificador seleccionado
         * en un subdocumento embebido.
         */
        $cadenaId = (int) $datos['cadena_id'];
        unset($datos['cadena_id']);

        $datos['cadena'] = $this->obtenerCadena($cadenaId);

        /*
         * Generación atómica del ID numérico.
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

        $datos['_id'] = (int) $contador['secuencia'];
        $datos['activo'] = true;

        Sucursal::create($datos);

        return redirect()
            ->route('admin.sucursales.index')
            ->with('success', 'Sucursal registrada correctamente.');
    }

    /*
    |--------------------------------------------------------------------------
    | Formulario de edición
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $sucursal = $this->buscarSucursal($id);

        return view('admin.sucursales.edit', [
            'sucursal' => $sucursal,
            'cadenas' => self::CADENAS,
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
            'cadena_id' => [
                'required',
                'integer',
                Rule::in(array_keys(self::CADENAS)),
            ],
        ]);

        $cadenaId = (int) $datos['cadena_id'];
        unset($datos['cadena_id']);

        $datos['cadena'] = $this->obtenerCadena($cadenaId);

        $sucursal->update($datos);

        return redirect()
            ->route('admin.sucursales.index')
            ->with('success', 'Sucursal actualizada correctamente.');
    }

    /*
    |--------------------------------------------------------------------------
    | Activar o desactivar una sucursal
    |--------------------------------------------------------------------------
    */
    public function cambiarEstado($id)
    {
        $sucursal = $this->buscarSucursal($id);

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

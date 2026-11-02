<?php

namespace App\Http\Controllers;

use App\Models\Precio;
use App\Models\Producto;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use MongoDB\BSON\ObjectId;
use MongoDB\Operation\FindOneAndUpdate;

class PrecioController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Registrar un nuevo precio
    |--------------------------------------------------------------------------
    */
    public function store(Request $request, $id)
    {
        $id = (int) $id;

        /*
         * Verificar que el producto exista y esté activo.
         */
        $producto = Producto::where('activo', true)
            ->findOrFail($id);

        /*
         * Validar los datos del formulario.
         */
        $datos = $request->validate([
            'id_sucursal' => [
                'required',
                'integer',
            ],
            'valor' => [
                'required',
                'numeric',
                'gt:0',
            ],
        ]);

        /*
         * Obtener la sucursal activa.
         */
        $sucursal = Sucursal::where(
            '_id',
            (int) $datos['id_sucursal']
        )
            ->where('activo', true)
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | Obtener identificador del usuario
        |--------------------------------------------------------------------------
        |
        | Admitimos identificadores numéricos y
        | ObjectId de usuarios históricos.
        |
        */
        $usuarioId = $request->user()->getKey();

        if ($usuarioId instanceof ObjectId) {
            // Mantener ObjectId.
        } elseif (is_int($usuarioId)) {
            // Mantener entero.
        } elseif (is_string($usuarioId)) {
            if (ctype_digit($usuarioId)) {
                $usuarioId = (int) $usuarioId;
            } elseif (preg_match('/^[a-f0-9]{24}$/i', $usuarioId)) {
                $usuarioId = new ObjectId($usuarioId);
            } else {
                throw new \RuntimeException(
                    'El identificador del usuario no es válido.'
                );
            }
        } else {
            throw new \RuntimeException(
                'El identificador del usuario no es válido.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Generar identificador numérico para el precio
        |--------------------------------------------------------------------------
        |
        | La operación atómica evita que dos precios
        | reciban el mismo identificador.
        |
        */
        $contador = DB::connection('mongodb')
            ->getMongoDB()
            ->selectCollection('contadores')
            ->findOneAndUpdate(
                ['_id' => 'precios'],
                ['$inc' => ['secuencia' => 1]],
                [
                    'returnDocument' => FindOneAndUpdate::RETURN_DOCUMENT_AFTER,
                ]
            );

        if ($contador === null) {
            throw new \RuntimeException(
                'No existe el contador de precios en MongoDB.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Guardar el nuevo precio
        |--------------------------------------------------------------------------
        |
        | Cada registro es independiente para
        | conservar el historial de precios.
        |
        */
        Precio::create([
            '_id' => (int) $contador['secuencia'],

            'producto_id' => (int) $producto->id,

            'sucursal' => [
                '_id' => (int) $sucursal->id,
                'nombre' => $sucursal->nombre,
                'comuna' => $sucursal->comuna,
            ],

            'usuario_id' => $usuarioId,

            'valor' => $datos['valor'],

            'fecha_hora' => now('UTC'),
        ]);

        /*
         * Regresar al producto con confirmación.
         */
        return redirect()
            ->route('productos.show', $producto->id)
            ->with(
                'success',
                'Precio registrado correctamente.'
            );
    }
}

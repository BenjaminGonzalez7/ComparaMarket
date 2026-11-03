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
    | REGISTRAR UN NUEVO PRECIO
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, $id)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. NORMALIZAR IDENTIFICADOR DEL PRODUCTO
        |--------------------------------------------------------------------------
        |
        | Los productos pueden utilizar identificadores
        | numericos o ObjectId de MongoDB.
        |
        */

        $idTexto = (string) $id;

        if (preg_match('/^[a-f0-9]{24}$/i', $idTexto)) {

            $productoId = new ObjectId($idTexto);

        } elseif (ctype_digit($idTexto)) {

            $productoId = (int) $idTexto;

        } else {

            abort(404, 'Identificador de producto no válido.');

        }

        /*
        |--------------------------------------------------------------------------
        | 2. VERIFICAR QUE EL PRODUCTO EXISTA Y ESTE ACTIVO
        |--------------------------------------------------------------------------
        |
        | Utilizamos where('_id', ...) en lugar de findOrFail().
        | Esto evita problemas con los tipos de identificadores
        | de MongoDB.
        |
        */

        $producto = Producto::where('_id', $productoId)
            ->where('activo', true)
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | 3. VALIDAR LOS DATOS DEL FORMULARIO
        |--------------------------------------------------------------------------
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
        |--------------------------------------------------------------------------
        | 4. OBTENER LA SUCURSAL ACTIVA
        |--------------------------------------------------------------------------
        */

        $sucursal = Sucursal::where(
            '_id',
            (int) $datos['id_sucursal']
        )
            ->where('activo', true)
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | 5. OBTENER IDENTIFICADOR DEL USUARIO
        |--------------------------------------------------------------------------
        */

        $usuario = $request->user();

        if (!$usuario) {
            return redirect()
                ->route('login');
        }

        $usuarioId = $usuario->getKey();

        if ($usuarioId instanceof ObjectId) {

            // Mantener ObjectId original.

        } elseif (is_int($usuarioId)) {

            // Mantener identificador numerico.

        } elseif (is_string($usuarioId)) {

            if (preg_match('/^[a-f0-9]{24}$/i', $usuarioId)) {

                $usuarioId = new ObjectId($usuarioId);

            } elseif (ctype_digit($usuarioId)) {

                $usuarioId = (int) $usuarioId;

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
        | 6. OBTENER COLECCIONES DE MONGODB
        |--------------------------------------------------------------------------
        */

        $mongo = DB::connection('mongodb')->getDatabase();

        $coleccionPrecios = $mongo->selectCollection('precios');

        $coleccionContadores = $mongo->selectCollection('contadores');

        /*
        |--------------------------------------------------------------------------
        | 7. OBTENER EL MAYOR ID NUMERICO EXISTENTE
        |--------------------------------------------------------------------------
        */

        $ultimoPrecioNumerico = $coleccionPrecios->findOne(
            [
                '_id' => [
                    '$type' => ['int', 'long'],
                ],
            ],
            [
                'sort' => [
                    '_id' => -1,
                ],
                'projection' => [
                    '_id' => 1,
                ],
            ]
        );

        $ultimoId = $ultimoPrecioNumerico !== null
            ? (int) $ultimoPrecioNumerico['_id']
            : 0;

        $ultimoId = max(0, $ultimoId);

        /*
        |--------------------------------------------------------------------------
        | 8. SINCRONIZAR CONTADOR
        |--------------------------------------------------------------------------
        |
        | Se conserva la secuencia mas alta.
        | El contador no retrocede.
        |
        */

        $coleccionContadores->updateOne(
            [
                '_id' => 'precios',
            ],
            [
                '$max' => [
                    'secuencia' => $ultimoId,
                ],
            ],
            [
                'upsert' => true,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 9. GENERAR SIGUIENTE IDENTIFICADOR
        |--------------------------------------------------------------------------
        */

        $contador = $coleccionContadores->findOneAndUpdate(
            [
                '_id' => 'precios',
            ],
            [
                '$inc' => [
                    'secuencia' => 1,
                ],
            ],
            [
                'returnDocument' =>
                    FindOneAndUpdate::RETURN_DOCUMENT_AFTER,
            ]
        );

        if (
            $contador === null ||
            !isset($contador['secuencia'])
        ) {

            throw new \RuntimeException(
                'No fue posible generar el identificador del precio.'
            );

        }

        $nuevoPrecioId = (int) $contador['secuencia'];

        /*
        |--------------------------------------------------------------------------
        | 10. GUARDAR EL PRECIO
        |--------------------------------------------------------------------------
        |
        | Cada registro se almacena de manera independiente,
        | conservando los precios anteriores como historial.
        |
        */

        Precio::create([
            '_id' => $nuevoPrecioId,

            'producto_id' => $productoId,

            'sucursal' => [
                '_id' => (int) $sucursal->getKey(),
                'nombre' => $sucursal->nombre,
                'comuna' => $sucursal->comuna,
            ],

            'usuario_id' => $usuarioId,

            'valor' => $datos['valor'],

            'fecha_hora' => now('UTC'),
        ]);

        /*
        |--------------------------------------------------------------------------
        | 11. REGRESAR AL PRODUCTO
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('productos.show', [
                'id' => (string) $producto->getKey(),
            ])
            ->with(
                'success',
                'Precio registrado correctamente.'
            );
    }
}

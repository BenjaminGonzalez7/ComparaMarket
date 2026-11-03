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
        | ComparaMarket utiliza productos con identificadores
        | numéricos y productos con ObjectId de MongoDB.
        |
        */

        $idTexto = (string) $id;

        if (preg_match('/^[a-f0-9]{24}$/i', $idTexto)) {

            $productoId = $idTexto;

        } elseif (ctype_digit($idTexto)) {

            $productoId = (int) $idTexto;

        } else {

            abort(404, 'Identificador de producto no válido.');

        }

        /*
        |--------------------------------------------------------------------------
        | 2. VERIFICAR QUE EL PRODUCTO ESTÉ ACTIVO
        |--------------------------------------------------------------------------
        */

        $producto = Producto::where('activo', true)
            ->findOrFail($productoId);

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
        |
        | Las sucursales actuales utilizan identificadores
        | numéricos. Se conserva este comportamiento.
        |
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
        |
        | Se admiten identificadores numéricos y ObjectId.
        |
        */

        $usuarioId = $request->user()->getKey();

        if ($usuarioId instanceof ObjectId) {

            // Conservar el ObjectId original.

        } elseif (is_int($usuarioId)) {

            // Conservar el entero original.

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
        | 6. CONEXIÓN A LAS COLECCIONES DE MONGODB
        |--------------------------------------------------------------------------
        */

        $mongo = DB::connection('mongodb')->getMongoDB();

        $coleccionPrecios = $mongo->selectCollection('precios');

        $coleccionContadores = $mongo->selectCollection('contadores');

        /*
        |--------------------------------------------------------------------------
        | 7. OBTENER EL MAYOR ID NUMÉRICO EXISTENTE
        |--------------------------------------------------------------------------
        |
        | Buscamos únicamente identificadores numéricos.
        |
        | Los documentos que utilicen ObjectId no interfieren
        | con la secuencia de los precios numéricos.
        |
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
        | 8. INICIALIZAR O SINCRONIZAR EL CONTADOR
        |--------------------------------------------------------------------------
        |
        | Si no existe el documento:
        |   Se crea automáticamente.
        |
        | Si ya existe:
        |   Se conserva la secuencia más alta.
        |
        | Esto impide que el contador vuelva a comenzar
        | desde 1 cuando ya existen precios registrados.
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
        | 9. OBTENER EL SIGUIENTE IDENTIFICADOR
        |--------------------------------------------------------------------------
        |
        | La operación $inc es atómica: dos solicitudes
        | no obtendrán el mismo número del contador.
        |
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
        | 10. GUARDAR EL NUEVO PRECIO
        |--------------------------------------------------------------------------
        |
        | Cada registro es independiente.
        |
        | Los precios anteriores no se sobrescriben,
        | por lo que pueden consultarse en el historial.
        |
        */

        Precio::create([
            '_id' => $nuevoPrecioId,

            'producto_id' => $productoId,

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
        |--------------------------------------------------------------------------
        | 11. REGRESAR AL PRODUCTO
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('productos.show', [
                'id' => $producto->id,
            ])
            ->with(
                'success',
                'Precio registrado correctamente.'
            );
    }
}

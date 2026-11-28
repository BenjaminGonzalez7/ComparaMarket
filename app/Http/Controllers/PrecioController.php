<?php

namespace App\Http\Controllers;

use App\Models\Precio;
use App\Models\Producto;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use MongoDB\BSON\UTCDateTime;
use MongoDB\BSON\ObjectId;
use MongoDB\Driver\Exception\RuntimeException as MongoException;
use MongoDB\Driver\ReadConcern;
use MongoDB\Driver\ReadPreference;
use MongoDB\Driver\WriteConcern;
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
                'bail',
                'required',
                'regex:/\A[0-9]+\z/',
                'integer',
                'min:1',
                'max:'.config('precios.maximo_clp'),
            ],
        ], [
            'valor.required' => 'Ingresa el precio en pesos chilenos.',
            'valor.regex' => 'Ingresa el precio en pesos enteros, sin decimales.',
            'valor.integer' => 'Ingresa un importe entero válido.',
            'valor.min' => 'El precio debe ser de al menos $1 CLP.',
            'valor.max' => 'El precio no puede superar el máximo configurado de :max CLP.',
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

        $conexion = DB::connection('mongodb');
        $mongo = $conexion->getDatabase();
        $precios = $mongo->selectCollection('precios');
        $contadores = $mongo->selectCollection('contadores');
        $importe = (int) $datos['valor'];
        $sucursalId = (int) $sucursal->getKey();
        $minutos = max(1, config('precios.duplicados_minutos'));

        // El alta inicial es idempotente y no reserva ningún reporte ni consume un ID.
        try {
            $claveContador = ['_id' => 'precios'];
            if ($contadores->findOne($claveContador, ['readPreference' => new ReadPreference(ReadPreference::PRIMARY)]) === null) {
                $contadores->updateOne(
                    $claveContador,
                    ['$setOnInsert' => ['secuencia' => 0]],
                    ['upsert' => true, 'writeConcern' => new WriteConcern(WriteConcern::MAJORITY)],
                );
            }

            $conexion->transaction(function () use ($conexion, $precios, $contadores, $productoId, $sucursalId, $usuarioId, $importe, $minutos, $sucursal) {
                $opciones = ['session' => $conexion->getSession()];
                $ultimo = $precios->findOne(
                    ['_id' => ['$type' => ['int', 'long']]],
                    $opciones + ['sort' => ['_id' => -1], 'projection' => ['_id' => 1]],
                );

                // Este documento común serializa las transacciones. Una instantánea
                // anterior a una escritura concurrente provoca un conflicto y se reintenta.
                $contador = $contadores->findOneAndUpdate(
                    ['_id' => 'precios'],
                    [['$set' => ['secuencia' => ['$add' => [
                        ['$max' => ['$secuencia', (int) ($ultimo['_id'] ?? 0)]],
                        1,
                    ]]]]],
                    $opciones + ['returnDocument' => FindOneAndUpdate::RETURN_DOCUMENT_AFTER],
                );

                $fecha = now('UTC');
                $desde = new UTCDateTime($fecha->subMinutes($minutos));
                $coincidencia = $precios->findOne([
                    'producto_id' => $productoId,
                    'usuario_id' => $usuarioId,
                    'valor' => $importe,
                    '$and' => [
                        ['$or' => [['sucursal._id' => $sucursalId], ['sucursal.id' => $sucursalId]]],
                        ['$or' => [
                            ['fecha_hora' => ['$gt' => $desde]],
                            ['fecha_hora' => ['$type' => 'string'], '$expr' => ['$gt' => [
                                ['$convert' => ['input' => '$fecha_hora', 'to' => 'date', 'onError' => null]],
                                $desde,
                            ]]],
                        ]],
                    ],
                ], $opciones + ['projection' => ['_id' => 1]]);

                if ($coincidencia !== null) {
                    throw ValidationException::withMessages([
                        'valor' => "Ya registraste este importe para este producto y sucursal en los últimos $minutos minutos.",
                    ]);
                }

                if (! isset($contador['secuencia'])) {
                    throw new \RuntimeException('No se pudo generar el identificador del precio.');
                }

                Precio::create([
                    '_id' => (int) $contador['secuencia'],
                    'producto_id' => $productoId,
                    'sucursal' => [
                        '_id' => $sucursalId,
                        'nombre' => $sucursal->nombre,
                        'comuna' => $sucursal->comuna,
                    ],
                    'usuario_id' => $usuarioId,
                    'valor' => $importe,
                    'fecha_hora' => $fecha,
                ]);
            }, attempts: 5, options: [
                'readConcern' => new ReadConcern(ReadConcern::SNAPSHOT),
                'readPreference' => new ReadPreference(ReadPreference::PRIMARY),
                'writeConcern' => new WriteConcern(WriteConcern::MAJORITY),
            ]);
        } catch (MongoException $e) {
            report($e);

            $mensaje = $e->hasErrorLabel('UnknownTransactionCommitResult')
                ? 'No pudimos confirmar el resultado. Revisa el historial antes de volver a enviar el precio.'
                : 'No se pudo registrar el precio en este momento. Intenta nuevamente.';

            if ($request->expectsJson()) {
                abort(503, $mensaje);
            }

            return back()->withInput()->withErrors(['valor' => $mensaje]);
        }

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

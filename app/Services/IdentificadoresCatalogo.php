<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use MongoDB\BSON\Int64;
use MongoDB\BSON\ObjectId;
use MongoDB\Driver\Exception\RuntimeException as MongoException;
use MongoDB\Driver\ReadPreference;
use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Operation\FindOneAndUpdate;

class IdentificadoresCatalogo
{
    public function siguiente(string $coleccion, int $piso = 0): int
    {
        $mongo = DB::connection('mongodb')->getDatabase();
        $documentos = $mongo->selectCollection($coleccion);
        $contadores = $mongo->selectCollection('contadores');
        $lectura = ['projection' => ['_id' => 1], 'readPreference' => new ReadPreference(ReadPreference::PRIMARY)];
        $mayor = $documentos->findOne(
            ['_id' => ['$type' => ['int', 'long']]],
            $lectura + ['sort' => ['_id' => -1]],
        );

        do {
            try {
                $contador = $contadores->findOneAndUpdate(
                    ['_id' => $coleccion],
                    [['$set' => ['secuencia' => ['$add' => [
                        ['$max' => [['$ifNull' => ['$secuencia', 0]], max($piso, (int) (string) ($mayor['_id'] ?? 0))]],
                        1,
                    ]]]]],
                    ['upsert' => true, 'returnDocument' => FindOneAndUpdate::RETURN_DOCUMENT_AFTER],
                );
            } catch (MongoException $e) {
                // Dos solicitudes pueden intentar inicializar el mismo contador.
                if ($e->getCode() !== 11000) {
                    throw $e;
                }

                continue;
            }

            $secuencia = $contador['secuencia'] ?? null;
            if ($secuencia instanceof Int64) {
                $secuencia = (int) (string) $secuencia;
            }
            if (! is_int($secuencia) || $secuencia < 1) {
                throw new \RuntimeException("Secuencia no válida para {$coleccion}.");
            }

            // Evita colisiones BSON y URLs ambiguas con cadenas numéricas históricas.
            if ($documentos->findOne(['_id' => ['$in' => [$secuencia, (string) $secuencia]]], $lectura) === null) {
                return $secuencia;
            }
        } while (true);
    }

    public static function original(Model $modelo): mixed
    {
        return $modelo->getRawOriginal('_id') ?? $modelo->getRawOriginal('id') ?? $modelo->getKey();
    }

    public function buscar(Model $modelo, string $id): Model
    {
        if (preg_match('/\A[a-f0-9]{24}\z/i', $id)) {
            $nativo = new ObjectId($id);
        } else {
            $entero = filter_var($id, FILTER_VALIDATE_INT);
            $nativo = $entero !== false && (string) $entero === $id ? $entero : null;
        }

        if ($nativo !== null) {
            $documento = $modelo->newQuery()->whereRaw(['_id' => $nativo])->first();
            if ($documento !== null) {
                return $documento;
            }
        }

        return $modelo->newQuery()->whereRaw(['_id' => $id])->firstOrFail();
    }
}

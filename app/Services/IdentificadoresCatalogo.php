<?php

namespace App\Services;

use Illuminate\Database\Eloquent\ModelNotFoundException;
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

    public static function parametrosRuta(Model $modelo): array
    {
        $id = self::original($modelo);

        return match (true) {
            $id instanceof ObjectId => ['id' => (string) $id, 'tipo_id' => 'oid'],
            $id instanceof Int64, is_int($id) => ['id' => (string) $id, 'tipo_id' => 'entero'],
            default => ['id' => self::codificarTexto((string) $id), 'tipo_id' => 'texto'],
        };
    }

    public function buscar(Model $modelo, string $id, mixed $tipo = null): Model
    {
        $oid = preg_match('/\A[a-f0-9]{24}\z/i', $id) ? new ObjectId($id) : null;
        $numero = filter_var($id, FILTER_VALIDATE_INT);
        $entero = $numero !== false && (string) $numero === $id ? $numero : null;

        if ($tipo !== null) {
            $valor = match ($tipo) {
                'oid' => $oid,
                'entero' => $entero,
                'texto' => self::decodificarTexto($id),
                default => null,
            };

            if ($valor === null) {
                throw (new ModelNotFoundException)->setModel($modelo::class);
            }

            return $modelo->newQuery()->whereRaw(['_id' => $valor])->firstOrFail();
        }

        // Las rutas antiguas solo son seguras cuando el texto identifica un único documento.
        $candidatos = [$id];
        if (($nativo = $oid ?? $entero) !== null) {
            $candidatos[] = $nativo;
        }

        $documentos = $modelo->newQuery()->whereRaw(['_id' => ['$in' => $candidatos]])->limit(2)->get();
        if ($documentos->count() !== 1) {
            throw (new ModelNotFoundException)->setModel($modelo::class);
        }

        return $documentos->first();
    }

    private static function codificarTexto(string $id): string
    {
        return rtrim(strtr(base64_encode($id), '+/', '-_'), '=');
    }

    private static function decodificarTexto(string $id): ?string
    {
        $texto = base64_decode(strtr($id, '-_', '+/'), strict: true);

        return $texto !== false && $texto !== '' && mb_check_encoding($texto, 'UTF-8')
            && self::codificarTexto($texto) === $id ? $texto : null;
    }
}

<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use DateTimeInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use MongoDB\BSON\Decimal128;
use MongoDB\BSON\Int64;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;
use MongoDB\Database;

class ComparacionPrecios
{
    public const PATRON_FECHA = '\A(\d{4})-(\d{2})-(\d{2})(?:[T ](?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d(?:\.\d{1,6})?)?(?:Z|[+-](?:[01]\d|2[0-3]):?[0-5]\d)?)?\z';

    private const TIPOS = ['typeMap' => ['root' => 'array', 'document' => 'array', 'array' => 'array']];

    public function producto(string $id): ?array
    {
        $productos = $this->mongo()->selectCollection('productos');
        $nativo = $this->alternativa($id);

        if ($nativo !== null) {
            $producto = $productos->findOne(['_id' => $nativo], self::TIPOS);
            if ($producto !== null) {
                return $producto;
            }
        }

        return $productos->findOne(['_id' => $id], self::TIPOS);
    }

    public function reportes(array $producto): iterable
    {
        return $this->mongo()->selectCollection('precios')->find(
            ['producto_id' => ['$in' => $this->referenciasProducto($producto)]],
            self::TIPOS + ['projection' => ['producto_id' => 1, 'sucursal' => 1, 'valor' => 1, 'fecha_hora' => 1]],
        );
    }

    public function referenciasProducto(array $producto): array
    {
        $mongo = $this->mongo();
        $id = $producto['_id'];
        $referencias = [$id];
        $alternativa = $this->alternativa($id);

        // Una referencia legada solo se reconcilia si no identifica otro producto.
        if ($alternativa !== null && $mongo->selectCollection('productos')->findOne(
            ['_id' => $alternativa],
            ['projection' => ['_id' => 1]],
        ) === null) {
            $referencias[] = $alternativa;
        }

        return $referencias;
    }

    public function paraProducto(array $producto): Collection
    {
        $sucursales = [];
        foreach ($this->mongo()->selectCollection('sucursales')->find(
            [],
            self::TIPOS + ['projection' => ['nombre' => 1, 'comuna' => 1, 'activo' => 1]],
        ) as $sucursal) {
            $sucursales[$this->clave($sucursal['_id'])] = $sucursal;
        }

        $elegidos = [];
        $ahora = now('UTC');
        $umbral = $ahora->subDays(max(1, config('precios.antiguedad_dias')));

        foreach ($this->reportes($producto) as $reporte) {
            $id = data_get($reporte, 'sucursal._id') ?? data_get($reporte, 'sucursal.id');
            $clave = $this->clave($id);
            $alternativa = $this->alternativa($id);
            $sucursal = $sucursales[$clave] ?? $sucursales[$this->clave($alternativa)] ?? null;

            $valor = $reporte['valor'] ?? null;
            if ($valor instanceof Decimal128 || $valor instanceof Int64) {
                $valor = (string) $valor;
            }

            if (($sucursal['activo'] ?? false) !== true || ! is_numeric($valor)
                || ! is_finite((float) $valor) || (float) $valor <= 0) {
                continue;
            }

            $fecha = self::fecha($reporte['fecha_hora'] ?? null);
            if ($fecha?->greaterThan($ahora)) {
                $fecha = null;
            }

            $idReporte = $reporte['_id'];
            $claveSucursal = $this->clave($sucursal['_id']);
            $anterior = $elegidos[$claveSucursal] ?? null;
            if ($anterior !== null) {
                $orden = (($fecha !== null) <=> ($anterior->fecha_hora !== null)) ?: ($fecha <=> $anterior->fecha_hora);
                if ($orden < 0 || ($orden === 0 && $this->compararIds($idReporte, $anterior->id) <= 0)) {
                    continue;
                }
            }

            $elegidos[$claveSucursal] = (object) [
                'id' => $idReporte,
                'sucursal' => $sucursal,
                'valor' => (float) $valor,
                'fecha_hora' => $fecha,
                'antiguedad' => $fecha === null ? 'desconocida' : ($fecha->lt($umbral) ? 'antiguo' : 'reciente'),
            ];
        }

        return collect($elegidos)->sort(
            fn ($a, $b) => ($a->valor <=> $b->valor) ?: $this->compararIds($a->sucursal['_id'], $b->sucursal['_id']),
        )->values();
    }

    public static function fecha(mixed $valor): ?CarbonImmutable
    {
        if ($valor instanceof UTCDateTime) {
            return CarbonImmutable::instance($valor->toDateTime());
        }

        if ($valor instanceof DateTimeInterface) {
            return CarbonImmutable::instance($valor);
        }

        if (! is_string($valor) || ! preg_match(
            '/'.self::PATRON_FECHA.'/',
            $valor,
            $partes,
        ) || ! checkdate((int) $partes[2], (int) $partes[3], (int) $partes[1])) {
            return null;
        }

        return CarbonImmutable::parse($valor, 'UTC')->utc();
    }

    private function alternativa(mixed $id): int|string|ObjectId|null
    {
        if ($id instanceof ObjectId || $id instanceof Int64 || is_int($id)) {
            return (string) $id;
        }

        if (! is_string($id)) {
            return null;
        }

        if (preg_match('/\A[a-f0-9]{24}\z/i', $id)) {
            return new ObjectId($id);
        }

        $numero = filter_var($id, FILTER_VALIDATE_INT);

        return $numero !== false && (string) $numero === $id ? $numero : null;
    }

    private function clave(mixed $id): ?string
    {
        return match (true) {
            $id instanceof ObjectId => 'oid:'.$id,
            $id instanceof Int64, is_int($id) => 'int:'.$id,
            is_string($id) => 'str:'.$id,
            default => null,
        };
    }

    private function compararIds(mixed $a, mixed $b): int
    {
        if ((is_int($a) || $a instanceof Int64) && (is_int($b) || $b instanceof Int64)) {
            return (int) (string) $a <=> (int) (string) $b;
        }

        return strcmp($this->clave($a) ?? '', $this->clave($b) ?? '');
    }

    private function mongo(): Database
    {
        return DB::connection('mongodb')->getDatabase();
    }
}

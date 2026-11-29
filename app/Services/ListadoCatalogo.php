<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use MongoDB\BSON\Regex;

class ListadoCatalogo
{
    public const POR_PAGINA = 25;

    public const PRODUCTOS = ['nombre', 'marca', 'codigo_barra'];

    public static function filtros(Request $request, bool $admin = false): array
    {
        $reglas = ['buscar' => ['nullable', 'string', 'max:100', 'not_regex:/\x00/']];
        if ($admin) {
            $reglas['estado'] = ['nullable', Rule::in(['todos', 'activo', 'inactivo'])];
        }

        return $request->validate($reglas);
    }

    public static function consultar(Builder $consulta, array $campos, array $filtros, bool $admin = false): Builder
    {
        if (($termino = $filtros['buscar'] ?? '') !== '') {
            $patron = preg_quote($termino);
            if ($admin) {
                // Quita tildes latinas sin convertir caracteres Unicode ajenos al español en un patrón vacío.
                $base = preg_replace(
                    ['/[áàäâã]/u', '/[éèëê]/u', '/[íìïî]/u', '/[óòöôõ]/u', '/[úùüû]/u', '/ñ/u', '/ç/u', '/(?<=\p{Latin})\p{M}+/u'],
                    ['a', 'e', 'i', 'o', 'u', 'n', 'c', ''],
                    mb_strtolower($termino),
                ) ?? $termino;
                $patron = strtr(preg_quote($base), [
                    'a' => '[aáàäâã]\\p{M}*', 'e' => '[eéèëê]\\p{M}*',
                    'i' => '[iíìïî]\\p{M}*', 'o' => '[oóòöôõ]\\p{M}*',
                    'u' => '[uúùüû]\\p{M}*', 'n' => '[nñ]\\p{M}*', 'c' => '[cç]\\p{M}*',
                ]);

                $partes = [];
                foreach ($campos as $campo) {
                    if ($partes !== []) {
                        $partes[] = ' ';
                    }
                    $partes[] = ['$convert' => ['input' => '$'.$campo, 'to' => 'string', 'onError' => '', 'onNull' => '']];
                }

                $consulta->whereRaw(['$expr' => ['$regexMatch' => [
                    'input' => ['$concat' => $partes],
                    'regex' => new Regex($patron, 'i'),
                ]]]);
            } else {
                $regex = new Regex($patron, 'i');
                $consulta->whereRaw(['$or' => array_map(fn (string $campo) => [$campo => $regex], $campos)]);
            }
        }

        $estado = $filtros['estado'] ?? 'todos';
        if ($estado === 'activo') {
            $consulta->where('activo', true);
        } elseif ($estado === 'inactivo') {
            $consulta->where('activo', '!=', true);
        }

        return $consulta->orderBy('nombre')->orderBy('_id');
    }
}

<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use MongoDB\BSON\Regex;
use MongoDB\BSON\UTCDateTime;

class HistorialPrecios
{
    public const POR_PAGINA = 25;

    public const PUNTOS_GRAFICO = 120;

    public function consultar(Request $request, array $referencias): array
    {
        $filtros = $request->validate([
            'sucursal' => ['nullable', 'string', 'max:100'],
        ]);

        $periodo = $request->query('periodo', '1');
        if (! in_array($periodo, ['1', '3', '6', '12'], true)) {
            $periodo = '1';
        }
        $sucursal = $filtros['sucursal'] ?? '';
        $pagina = LengthAwarePaginator::resolveCurrentPage();
        $filtroSucursal = $sucursal === '' ? [] : [['$match' => ['sucursal_id' => $sucursal]]];
        $desde = new UTCDateTime(now()->subMonths((int) $periodo));
        $orden = ['$sort' => ['fecha_hora' => -1, 'microsegundos' => -1, '_id' => -1]];
        $periodoYOrden = [
            ...$filtroSucursal,
            ['$match' => ['fecha_hora' => ['$gte' => $desde]]],
            $orden,
        ];

        $resultado = DB::connection('mongodb')->getCollection('precios')->aggregate([
            ['$match' => ['producto_id' => ['$in' => $referencias]]],
            ['$project' => [
                'sucursal' => ['$ifNull' => ['$sucursal', null]],
                'sucursal_id' => ['$convert' => [
                    'input' => ['$ifNull' => ['$sucursal._id', '$sucursal.id']],
                    'to' => 'string', 'onError' => null, 'onNull' => null,
                ]],
                'fecha_hora' => $this->fechaMongo(),
                'microsegundos' => ['$substrBytes' => [
                    ['$concat' => [['$ifNull' => [$this->fraccion(), '']], '0000000']],
                    4, 3,
                ]],
                'valor' => ['$convert' => ['input' => '$valor', 'to' => 'double', 'onError' => 0, 'onNull' => 0]],
            ]],
            ['$facet' => [
                'filas' => [...$periodoYOrden, ['$skip' => ($pagina - 1) * self::POR_PAGINA], ['$limit' => self::POR_PAGINA]],
                'resumen' => [
                    ...$filtroSucursal,
                    ['$match' => ['fecha_hora' => ['$gte' => $desde]]],
                    ['$group' => [
                        '_id' => null, 'total' => ['$sum' => 1], 'minimo' => ['$min' => '$valor'], 'maximo' => ['$max' => '$valor'],
                    ]],
                ],
                'grafico' => [
                    ...$periodoYOrden, ['$limit' => self::PUNTOS_GRAFICO],
                    ['$project' => ['_id' => 0, 'fecha_hora' => 1, 'valor' => 1]],
                ],
                'hay_historial' => [...$filtroSucursal, ['$limit' => 1], ['$project' => ['_id' => 1]]],
                'sucursales' => [
                    ['$match' => ['sucursal_id' => ['$ne' => null]]],
                    ['$group' => [
                        '_id' => '$sucursal_id',
                        'nombre' => ['$top' => ['sortBy' => $orden['$sort'], 'output' => '$sucursal.nombre']],
                    ]],
                    ['$project' => [
                        '_id' => 0, 'id' => '$_id',
                        'nombre' => ['$ifNull' => ['$nombre', ['$concat' => ['Sucursal ', '$_id']]]],
                    ]],
                    ['$sort' => ['nombre' => 1, 'id' => 1]],
                ],
            ]],
        ], ['typeMap' => ['root' => 'array', 'document' => 'array', 'array' => 'array']])->toArray()[0];

        $resumen = $resultado['resumen'][0] ?? [];
        $total = $resumen['total'] ?? 0;
        $filas = collect($resultado['filas'])->map(function (array $fila) {
            $fila['fecha_hora'] = ComparacionPrecios::fecha($fila['fecha_hora']);

            return (object) $fila;
        });
        $historial = new LengthAwarePaginator($filas, $total, self::POR_PAGINA, $pagina, [
            'path' => $request->url(),
            'query' => array_filter(['periodo' => $periodo, 'sucursal' => $sucursal], fn ($valor) => $valor !== ''),
        ]);
        $grafico = collect($resultado['grafico'])->reverse()->values();

        return [
            'periodo' => $periodo,
            'sucursalSeleccionada' => $sucursal,
            'sucursalesHistorial' => collect($resultado['sucursales']),
            'historial' => $historial,
            'sinRegistrosPeriodo' => $total === 0 && $resultado['hay_historial'] !== [],
            'fechasGrafico' => $grafico->map(fn ($fila) => $fila['fecha_hora']->toDateTime()->format('d/m/Y'))->all(),
            'valoresGrafico' => $grafico->pluck('valor')->all(),
            'precioReciente' => $grafico->last()['valor'] ?? null,
            'precioMinimo' => $resumen['minimo'] ?? null,
            'precioMaximo' => $resumen['maximo'] ?? null,
            'limiteGrafico' => self::PUNTOS_GRAFICO,
        ];
    }

    private function fechaMongo(): array
    {
        // MongoDB representa fechas en milisegundos. Conservamos el resto aparte para ordenar.
        $convertir = ['$let' => [
            'vars' => ['fraccion' => ['$ifNull' => [$this->fraccion(), '']]],
            'in' => ['$convert' => [
                'input' => ['$cond' => [
                    ['$gt' => [['$strLenBytes' => '$$fraccion'], 4]],
                    ['$replaceAll' => [
                        'input' => '$fecha_hora', 'find' => '$$fraccion', 'replacement' => ['$substrBytes' => ['$$fraccion', 0, 4]],
                    ]],
                    '$fecha_hora',
                ]],
                'to' => 'date', 'onError' => null, 'onNull' => null,
            ]],
        ]];

        return ['$switch' => [
            'branches' => [
                ['case' => ['$eq' => [['$type' => '$fecha_hora'], 'date']], 'then' => '$fecha_hora'],
                [
                    'case' => ['$eq' => [['$type' => '$fecha_hora'], 'string']],
                    'then' => ['$cond' => [
                        ['$regexMatch' => ['input' => '$fecha_hora', 'regex' => new Regex('(?!0000-)'.ComparacionPrecios::PATRON_FECHA)]],
                        ['$let' => [
                            'vars' => ['dia' => ['$substrBytes' => ['$fecha_hora', 0, 10]]],
                            'in' => ['$cond' => [
                                ['$eq' => ['$$dia', ['$dateToString' => [
                                    'format' => '%Y-%m-%d',
                                    'date' => ['$dateFromString' => [
                                        'dateString' => '$$dia', 'format' => '%Y-%m-%d', 'onError' => null,
                                    ]],
                                ]]]],
                                $convertir,
                                null,
                            ]],
                        ]],
                        null,
                    ]],
                ],
            ],
            'default' => null,
        ]];
    }

    private function fraccion(): array
    {
        return ['$let' => [
            'vars' => ['coincidencia' => ['$regexFind' => [
                'input' => ['$cond' => [['$eq' => [['$type' => '$fecha_hora'], 'string']], '$fecha_hora', '']],
                'regex' => new Regex('\.[0-9]{1,6}'),
            ]]],
            'in' => '$$coincidencia.match',
        ]];
    }
}

<?php

return [
    // Límite configurable para cada reporte, en pesos chilenos enteros.
    'maximo_clp' => (int) env('PRECIOS_MAXIMO_CLP', 10_000_000),

    // Número de solicitudes de registro por cuenta en un minuto.
    'reportes_por_minuto' => (int) env('PRECIOS_REPORTES_POR_MINUTO', 10),

    'duplicados_minutos' => (int) env('PRECIOS_DUPLICADOS_MINUTOS', 5),
    'antiguedad_dias' => (int) env('PRECIOS_ANTIGUEDAD_DIAS', 30),
];

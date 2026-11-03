
<?php

use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| CONFIGURACIÓN DE PEST
|--------------------------------------------------------------------------
|
| Todas las pruebas Feature utilizan el TestCase de Laravel.
|
| No utilizamos RefreshDatabase porque ComparaMarket
| trabaja con MongoDB y necesita una estrategia específica
| para aislar y limpiar los datos de prueba.
|
*/

pest()
    ->extend(TestCase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| EXPECTATIVAS PERSONALIZADAS
|--------------------------------------------------------------------------
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| FUNCIONES AUXILIARES
|--------------------------------------------------------------------------
*/

function something()
{
    // Funciones auxiliares para pruebas futuras.
}

<?php

use Illuminate\Support\Facades\DB;
use MongoDB\BSON\Decimal128;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

beforeEach(function () {
    $this->mongo = DB::connection('mongodb')->getDatabase();
    $this->productoId = new ObjectId;
    $this->mongo->selectCollection('productos')->insertOne([
        '_id' => $this->productoId,
        'nombre' => 'Producto de comparación '.$this->productoId,
        'activo' => true,
    ]);
});

test('un producto desactivado queda fuera del catálogo y conserva su historial', function () {
    $this->mongo->selectCollection('productos')->updateOne(
        ['_id' => $this->productoId],
        ['$set' => ['activo' => false]],
    );
    $nombre = 'Producto de comparación '.$this->productoId;

    $this->get(route('productos.index'))->assertOk()->assertDontSee($nombre);
    $this->getJson(route('api.productos.index', ['buscar' => $nombre]))->assertJsonPath('total', 0);
    $this->get(route('productos.show', (string) $this->productoId))->assertNotFound();
    $this->getJson(route('api.productos.show', (string) $this->productoId))->assertNotFound();
    $this->get(route('productos.historial', (string) $this->productoId))
        ->assertOk()->assertSee('Producto desactivado')->assertSee('Volver al catálogo');
});

test('web y API seleccionan los mismos reportes y distinguen fechas antiguas, recientes y desconocidas', function () {
    $this->freezeSecond();
    $ahora = now('UTC');
    $sucursales = $this->mongo->selectCollection('sucursales');
    $idNumerico = fake()->unique()->numberBetween(1, 2147483647);
    $otroId = new ObjectId;
    $antigua = new ObjectId;
    $sinFecha = new ObjectId;
    $enUmbral = new ObjectId;
    $inactiva = new ObjectId;
    $sucursales->insertMany([
        ['_id' => $idNumerico, 'nombre' => 'Sucursal numérica', 'activo' => true],
        ['_id' => (string) $idNumerico, 'nombre' => 'Sucursal homónima inactiva', 'activo' => false],
        ['_id' => $otroId, 'nombre' => 'Sucursal reciente', 'activo' => true],
        ['_id' => $antigua, 'nombre' => 'Sucursal antigua', 'activo' => true],
        ['_id' => $sinFecha, 'nombre' => 'Sucursal sin fecha', 'activo' => true],
        ['_id' => $enUmbral, 'nombre' => 'Sucursal en el umbral', 'activo' => true],
        ['_id' => $inactiva, 'nombre' => 'Sucursal desactivada', 'activo' => false],
    ]);

    $reportes = $this->mongo->selectCollection('precios');
    $insertar = function (mixed $sucursal, mixed $fecha, int $valor, mixed $id = null, bool $legado = false) use ($reportes) {
        $reportes->insertOne([
            '_id' => $id ?? new ObjectId,
            'producto_id' => $legado ? (string) $this->productoId : $this->productoId,
            'sucursal' => $sucursal,
            'valor' => new Decimal128((string) $valor),
            'fecha_hora' => $fecha,
        ]);
    };
    $fechaEmpate = $ahora->subDays(2);
    $inicial = fake()->unique()->numberBetween(10, 2000000000);
    $insertar(['_id' => $idNumerico], new UTCDateTime($fechaEmpate), 1400, $inicial + 1);
    $insertar(['id' => $idNumerico], $fechaEmpate->format('Y-m-d\TH:i:sP'), 1450, $inicial, true);
    $insertar(['id' => $idNumerico], 'mañana', 100);
    $insertar(['_id' => (string) $idNumerico], new UTCDateTime($ahora), 1);
    $insertar(['id' => (string) $otroId], $ahora->subDay()->format('Y-m-d\TH:i:s'), 1400, legado: true);
    $insertar(['_id' => $otroId], new UTCDateTime($ahora->subDays(3)), 1700);
    $insertar(['_id' => $antigua], new UTCDateTime($ahora->subDays(30)->subSecond()), 800);
    $insertar(['_id' => $enUmbral], new UTCDateTime($ahora->subDays(30)), 2200);
    $insertar(['_id' => $sinFecha], '2026-02-30', 1990);
    $insertar(['_id' => $inactiva, 'nombre' => 'Sucursal desactivada'], new UTCDateTime($ahora), 2);
    $insertar(['_id' => new ObjectId], new UTCDateTime($ahora), 3);
    $insertar([], new UTCDateTime($ahora), 4);

    $api = $this->getJson(route('api.productos.show', (string) $this->productoId))
        ->assertOk()->assertJsonPath('data.menor_precio', 800);
    $filas = $api->json('data.precios');
    expect(array_column($filas, 'sucursal'))->toBe([
        'Sucursal antigua', 'Sucursal numérica', 'Sucursal reciente', 'Sucursal sin fecha', 'Sucursal en el umbral',
    ])->and(array_column($filas, 'valor'))->toBe([800, 1400, 1400, 1990, 2200])
        ->and(array_column($filas, 'antiguedad'))->toBe(['antiguo', 'reciente', 'reciente', 'desconocida', 'reciente'])
        ->and($filas[3]['fecha_hora'])->toBeNull();

    $web = $this->get(route('productos.show', (string) $this->productoId))
        ->assertOk()->assertSee('Puede estar desactualizado')->assertSee('Reporte reciente')
        ->assertSee('Antigüedad desconocida')->assertDontSee('Sucursal desactivada');
    expect($web->viewData('preciosOrdenados')->map(fn ($precio) => $precio->sucursal['nombre'])->all())
        ->toBe(array_column($filas, 'sucursal'));

    $this->get(route('productos.historial', (string) $this->productoId))
        ->assertOk()->assertSee('Sucursal desactivada');
});

test('un producto sin reportes elegibles devuelve una comparación vacía', function () {
    $this->mongo->selectCollection('precios')->insertOne([
        'producto_id' => $this->productoId,
        'sucursal' => ['_id' => new ObjectId],
        'valor' => 1,
        'fecha_hora' => new UTCDateTime(now()),
    ]);

    $this->get(route('productos.show', (string) $this->productoId))
        ->assertOk()->assertSee('No hay precios para comparar en sucursales activas');
    $this->getJson(route('api.productos.show', (string) $this->productoId))
        ->assertOk()->assertJsonPath('data.menor_precio', null)->assertJsonCount(0, 'data.precios');
});

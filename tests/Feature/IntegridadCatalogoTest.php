<?php

use App\Models\User;
use App\Services\IdentificadoresCatalogo;
use Database\Seeders\PrecioSeeder;
use Database\Seeders\ProductoSeeder;
use Database\Seeders\SucursalSeeder;
use Illuminate\Support\Facades\DB;
use MongoDB\BSON\Decimal128;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;
use MongoDB\Driver\Exception\BulkWriteException;
use Symfony\Component\Process\Process;

test('el alta de sucursal corrige su contador y preserva los IDs históricos', function () {
    $mongo = DB::connection('mongodb')->getDatabase();
    $sucursales = $mongo->selectCollection('sucursales');
    $contadores = $mongo->selectCollection('contadores');
    $ultimo = $sucursales->findOne(
        ['_id' => ['$type' => ['int', 'long']]],
        ['sort' => ['_id' => -1], 'projection' => ['_id' => 1]],
    );
    $base = max(2_000_000_000, (int) (string) ($ultimo['_id'] ?? 0)) + 10;
    $sucursales->insertMany([
        ['_id' => $base, 'nombre' => 'Sucursal numérica histórica', 'activo' => true],
        ['_id' => (string) ($base + 1), 'nombre' => 'Sucursal de cadena numérica', 'activo' => true],
    ]);
    $contadores->deleteOne(['_id' => 'sucursales']);
    expect($contadores->findOne(['_id' => 'sucursales']))->toBeNull();

    $this->actingAs(User::factory()->create(['rol' => ['nombre' => 'administrador']]));
    $datos = ['nombre' => 'Sucursal nueva', 'direccion' => 'Ruta 100', 'comuna' => 'Santiago', 'cadena_id' => 2];
    $this->post(route('admin.sucursales.store'), $datos)
        ->assertSessionHasNoErrors()->assertRedirect(route('admin.sucursales.index'));
    expect($sucursales->findOne(['_id' => $base + 2])['cadena']['nombre'])->toBe('Jumbo');

    $contadores->updateOne(['_id' => 'sucursales'], ['$set' => ['secuencia' => 1]]);
    $this->post(route('admin.sucursales.store'), array_replace($datos, ['nombre' => 'Otra sucursal']))
        ->assertSessionHasNoErrors()->assertRedirect(route('admin.sucursales.index'));
    expect($sucursales->findOne(['_id' => $base + 3])['nombre'])->toBe('Otra sucursal')
        ->and($sucursales->findOne(['_id' => (string) ($base + 1)])['nombre'])->toBe('Sucursal de cadena numérica');
});

test('dos procesos reservan secuencias distintas al inicializar el mismo contador', function () {
    $coleccion = 'sucursales_concurrencia';
    $mongo = DB::connection('mongodb')->getDatabase();
    $mongo->selectCollection($coleccion)->insertOne(['_id' => 40]);
    $inicio = microtime(true) + 1.5;
    $codigo = <<<'PHP'
require 'tests/bootstrap.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
usleep(max(0, (int) (((float) $argv[1] - microtime(true)) * 1000000)));
$ids = $app->make(App\Services\IdentificadoresCatalogo::class);
echo json_encode(array_map(fn () => $ids->siguiente($argv[2]), range(1, 5)));
PHP;
    $argumentos = [PHP_BINARY, '-c', php_ini_loaded_file(), '-r', $codigo, (string) $inicio, $coleccion];
    $primero = new Process($argumentos, base_path(), timeout: 20);
    $segundo = new Process($argumentos, base_path(), timeout: 20);
    $primero->start();
    $segundo->start();
    $primero->wait();
    $segundo->wait();

    expect($primero->isSuccessful())->toBeTrue()
        ->and($segundo->isSuccessful())->toBeTrue();
    $ids = array_merge(json_decode($primero->getOutput(), true, flags: JSON_THROW_ON_ERROR), json_decode($segundo->getOutput(), true, flags: JSON_THROW_ON_ERROR));
    sort($ids);
    expect($ids)->toBe(range(41, 50));
});

test('la administración y la API conservan los tipos de ID y permiten editar un ObjectId', function () {
    $mongo = DB::connection('mongodb')->getDatabase();
    $id = new ObjectId;
    $sucursales = $mongo->selectCollection('sucursales');
    $sucursales->insertMany([
        ['_id' => $id, 'nombre' => 'Sucursal BSON', 'activo' => true],
        ['_id' => '000123', 'nombre' => 'Sucursal de texto', 'activo' => true],
    ]);

    $this->actingAs(User::factory()->create(['rol' => ['nombre' => 'administrador']]));
    $this->get(route('admin.sucursales.edit', (string) $id))->assertOk();
    $this->put(route('admin.sucursales.update', (string) $id), [
        'nombre' => 'Sucursal BSON editada', 'direccion' => 'Ruta 200', 'comuna' => 'Quilpué', 'cadena_id' => 3,
    ])->assertSessionHasNoErrors()->assertRedirect(route('admin.sucursales.index'));

    expect($sucursales->findOne(['_id' => $id])['nombre'])->toBe('Sucursal BSON editada');
    $filas = collect($this->getJson(route('api.sucursales.index'))->assertOk()->json('data'))->keyBy('nombre');
    expect($filas['Sucursal BSON editada']['id'])->toBe((string) $id)
        ->and($filas['Sucursal de texto']['id'])->toBe('000123')
        ->and($filas['Sucursal BSON editada']['cadena'])->toBe('Santa Isabel');
});

test('el alta y la edición de productos conservan las categorías y rechazan códigos duplicados', function () {
    $mongo = DB::connection('mongodb')->getDatabase();
    $productos = $mongo->selectCollection('productos');
    $id = new ObjectId;
    $productos->insertOne(['_id' => $id, 'codigo_barra' => 'ETAPA-3-UNO', 'nombre' => 'Producto histórico',
        'categoria' => ['id' => 99, 'nombre' => 'Categoría histórica'], 'activo' => true]);
    $this->actingAs(User::factory()->create(['rol' => ['nombre' => 'administrador']]));
    $datos = ['codigo_barra' => 'ETAPA-3-UNO', 'nombre' => 'Producto nuevo', 'id_categoria' => 99];
    $this->post(route('admin.productos.store'), $datos)->assertSessionHasErrors('codigo_barra');

    $this->post(route('admin.productos.store'), array_replace($datos, ['codigo_barra' => 'ETAPA-3-DOS']))
        ->assertSessionHasNoErrors()->assertRedirect(route('admin.productos.index'));
    $nuevo = $productos->findOne(['codigo_barra' => 'ETAPA-3-DOS']);
    expect(is_int($nuevo['_id']))->toBeTrue()->and($nuevo['categoria']['_id'])->toBe(99);

    $this->get(route('admin.productos.edit', (string) $id))->assertOk();
    $this->put(route('admin.productos.update', (string) $id), array_replace($datos, ['codigo_barra' => 'ETAPA-3-DOS']))
        ->assertSessionHasErrors('codigo_barra');
    $this->put(route('admin.productos.update', (string) $id), array_replace($datos, ['nombre' => 'Producto editado']))
        ->assertSessionHasNoErrors()->assertRedirect(route('admin.productos.index'));
    expect($productos->findOne(['_id' => $id])['nombre'])->toBe('Producto editado');
});

test('los seeders de catálogo generan documentos compatibles y pueden volver a ejecutarse', function () {
    $productos = DB::connection('mongodb')->getCollection('productos');
    $productos->insertOne(['codigo_barra' => 'ETAPA-3-HISTORICO', 'categoria' => ['_id' => 1, 'nombre' => 'Categoría preexistente']]);
    $seeders = [ProductoSeeder::class, SucursalSeeder::class, PrecioSeeder::class];
    $this->seed($seeders);
    $mongo = DB::connection('mongodb')->getDatabase();
    $usuario = $mongo->selectCollection('usuarios')->findOne(['correo' => 'reportes-seed@example.test']);
    $filtro = ['usuario_id' => $usuario['_id']];
    $precios = $mongo->selectCollection('precios');
    $reportes = $precios->find($filtro)->toArray();
    expect($reportes)->toHaveCount(12)
        ->and($productos->findOne(['codigo_barra' => '780000000001'])['categoria']['_id'])->not->toBe(1)
        ->and($productos->findOne(['codigo_barra' => 'ETAPA-3-HISTORICO'])['categoria']['nombre'])->toBe('Categoría preexistente');

    foreach ($reportes as $reporte) {
        $producto = $mongo->selectCollection('productos')->findOne(['_id' => $reporte['producto_id']]);
        $sucursal = $mongo->selectCollection('sucursales')->findOne(['_id' => $reporte['sucursal']['_id']]);
        expect(is_int($reporte['_id']))->toBeTrue()
            ->and($reporte['fecha_hora'])->toBeInstanceOf(UTCDateTime::class)
            ->and($reporte['valor'])->toBeInstanceOf(Decimal128::class)
            ->and($producto['categoria']['_id'])->toBeInt()
            ->and($sucursal['cadena']['_id'])->toBeInt()
            ->and($reporte['sucursal']['nombre'])->toBe($sucursal['nombre']);
    }

    $this->seed($seeders);
    expect($precios->countDocuments($filtro))->toBe(12);
});

test('el índice parcial propuesto impide códigos duplicados y permite históricos vacíos o ausentes', function () {
    $productos = DB::connection('mongodb')->getCollection('productos_prueba_indice');
    $productos->createIndex(['codigo_barra' => 1], [
        'name' => 'productos_codigo_barra_unico',
        'unique' => true,
        'partialFilterExpression' => ['codigo_barra' => ['$type' => 'string', '$gt' => '']],
    ]);
    $productos->insertMany([[], [], ['codigo_barra' => ''], ['codigo_barra' => ''], ['codigo_barra' => '00123']]);

    expect(fn () => $productos->insertOne(['codigo_barra' => '00123']))->toThrow(BulkWriteException::class);
    expect($productos->countDocuments())->toBe(5);
});


test('el formulario de precios solo ofrece sucursales con ID numérico nativo', function () {
    $mongo = DB::connection('mongodb')->getDatabase();
    $id = new ObjectId;
    $mongo->selectCollection('productos')->insertOne(['_id' => $id, 'nombre' => 'Producto de formulario', 'activo' => true]);
    $mongo->selectCollection('sucursales')->insertMany([
        ['_id' => 1999999123, 'nombre' => 'Sucursal compatible con registro', 'activo' => true],
        ['_id' => new ObjectId, 'nombre' => 'Sucursal BSON fuera del formulario', 'activo' => true],
        ['_id' => '1999999124', 'nombre' => 'Sucursal de cadena fuera del formulario', 'activo' => true],
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('productos.show', (string) $id))
        ->assertOk()->assertSee('Sucursal compatible con registro')
        ->assertDontSee('Sucursal BSON fuera del formulario')
        ->assertDontSee('Sucursal de cadena fuera del formulario');
});

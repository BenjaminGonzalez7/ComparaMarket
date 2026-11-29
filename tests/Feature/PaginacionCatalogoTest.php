<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

test('el catálogo pagina los empates sin repetir productos y conserva la búsqueda', function () {
    $coleccion = DB::connection('mongodb')->getCollection('productos');
    $nombre = 'Paginación '.Str::uuid();
    $ids = [];
    foreach (range(1, 30) as $numero) {
        $ids[] = new ObjectId;
    }
    sort($ids);
    $coleccion->insertMany(array_map(fn ($id) => ['_id' => $id, 'nombre' => $nombre, 'activo' => true], $ids));
    $coleccion->insertOne(['nombre' => $nombre, 'activo' => false]);

    $primera = $this->get(route('productos.index', ['buscar' => $nombre]))->assertOk();
    $segunda = $this->get(route('productos.index', ['buscar' => $nombre, 'page' => 2]))->assertOk();
    $paginaUno = $primera->viewData('productos');
    $paginaDos = $segunda->viewData('productos');

    expect($paginaUno->nextPageUrl())->toContain('buscar=', 'page=2')
        ->and($paginaUno->total())->toBe(30)
        ->and($paginaUno->count())->toBe(25)
        ->and($paginaDos->count())->toBe(5)
        ->and($paginaUno->getCollection()->concat($paginaDos->getCollection())->map(fn ($producto) => (string) $producto->getKey())->all())
        ->toBe(array_map('strval', $ids));

    $this->get(route('dashboard', ['buscar' => $nombre]))->assertOk();
    $this->getJson(route('api.productos.index', ['buscar' => $nombre]))
        ->assertOk()->assertJsonPath('total', 30)->assertJsonCount(30, 'data');
    $this->getJson(route('productos.index', ['buscar' => ['malformado']]))
        ->assertUnprocessable()->assertJsonValidationErrors('buscar');
    $this->getJson(route('dashboard', ['buscar' => str_repeat('a', 101)]))
        ->assertUnprocessable()->assertJsonValidationErrors('buscar');
});

test('las sucursales públicas paginan y el panel conserva búsqueda y estado entre páginas', function () {
    $mongo = DB::connection('mongodb')->getDatabase();
    $nombre = '000-Café '.Str::uuid();
    $cadena = ['_id' => 1, 'nombre' => 'Líder'];
    $mongo->selectCollection('sucursales')->insertMany(array_map(
        fn () => ['nombre' => $nombre, 'activo' => true, 'cadena' => $cadena],
        range(1, 30),
    ));
    $mongo->selectCollection('sucursales')->insertOne(['nombre' => $nombre, 'activo' => false, 'cadena' => $cadena]);

    $primera = $this->get(route('sucursales.index'))->assertOk()->viewData('sucursales');
    $segunda = $this->get(route('sucursales.index', ['page' => 2]))->assertOk()->viewData('sucursales');
    expect($primera->count())->toBe(25)
        ->and($primera->getCollection()->map(fn ($s) => (string) $s->getKey())
            ->intersect($segunda->getCollection()->map(fn ($s) => (string) $s->getKey()))->isEmpty())->toBeTrue();

    $this->get(route('admin.sucursales.index'))->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create(['rol' => ['nombre' => 'administrador']]));
    $filtros = ['buscar' => Str::ascii($nombre), 'estado' => 'activo'];
    $pagina = $this->get(route('admin.sucursales.index', $filtros))->assertOk()->viewData('sucursales');
    expect($pagina->total())->toBe(30)
        ->and($pagina->nextPageUrl())->toContain('buscar=', 'estado=activo', 'page=2');
    $this->get(route('admin.sucursales.index', array_replace($filtros, ['estado' => 'inactivo'])))
        ->assertOk()->assertSee($nombre);
    $this->get(route('admin.productos.index'))->assertOk();
});

test('el historial pagina por fecha e ID y resume todo el período filtrado', function () {
    $this->freezeSecond();
    $mongo = DB::connection('mongodb')->getDatabase();
    $id = new ObjectId;
    $mongo->selectCollection('productos')->insertOne(['_id' => $id, 'nombre' => 'Historial paginado', 'activo' => true]);
    $fecha = now('UTC')->subDays(2);
    $ids = [];
    foreach (range(1, 130) as $i) {
        $ids[] = new ObjectId;
    }
    sort($ids);
    $precios = $mongo->selectCollection('precios');
    $precios->insertMany(array_map(fn ($i) => [
        '_id' => $ids[$i], 'producto_id' => $i % 2 ? $id : (string) $id,
        'sucursal' => $i % 2 ? ['_id' => 40, 'nombre' => 'Sucursal A'] : ['id' => '40', 'nombre' => 'Sucursal A'],
        'valor' => 500 + $i,
        'fecha_hora' => $i % 2 ? new UTCDateTime($fecha) : $fecha->format('Y-m-d\TH:i:sP'),
    ], range(0, 129)));
    $precios->insertMany([
        ['producto_id' => $id, 'sucursal' => ['_id' => 40], 'valor' => 1, 'fecha_hora' => '2026-02-30'],
        ['producto_id' => $id, 'sucursal' => ['_id' => 41, 'nombre' => 'Sucursal B'], 'valor' => 2, 'fecha_hora' => new UTCDateTime($fecha)],
        ['producto_id' => $id, 'sucursal' => ['_id' => 42, 'nombre' => 'Sucursal de otro período'], 'valor' => 2, 'fecha_hora' => new UTCDateTime($fecha->subMonths(4))],
    ]);
    $filtros = ['id' => (string) $id, 'sucursal' => '40', 'periodo' => '3'];
    $uno = $this->get(route('productos.historial', $filtros))->assertOk()->assertSee('120 reportes más recientes');
    $dos = $this->get(route('productos.historial', $filtros + ['page' => 2]))->assertOk();
    $pagina1 = $uno->viewData('historial');
    $pagina2 = $dos->viewData('historial');

    expect($pagina1->total())->toBe(130)->and($pagina1->count())->toBe(25)->and($pagina2->count())->toBe(25)
        ->and($pagina1->nextPageUrl())->toContain('sucursal=40', 'periodo=3', 'page=2')
        ->and($uno->viewData('precioMinimo'))->toEqual(500)
        ->and($uno->viewData('precioMaximo'))->toEqual(629)
        ->and($pagina2->total())->toBe($pagina1->total())
        ->and($dos->viewData('precioMinimo'))->toBe($uno->viewData('precioMinimo'))
        ->and($dos->viewData('precioMaximo'))->toBe($uno->viewData('precioMaximo'))
        ->and($dos->viewData('valoresGrafico'))->toBe($uno->viewData('valoresGrafico'))
        ->and($uno->viewData('valoresGrafico'))->toHaveCount(120)
        ->and($uno->viewData('sucursalesHistorial')->pluck('id')->all())->toContain('42')
        ->and($pagina1->getCollection()->concat($pagina2->getCollection())->map(fn ($fila) => (string) $fila->_id)->all())
        ->toBe(array_map('strval', array_slice(array_reverse($ids), 0, 50)));
});


test('el historial preserva el orden de fechas históricas con precisión inferior a un milisegundo', function () {
    $mongo = DB::connection('mongodb')->getDatabase();
    $id = new ObjectId;
    $fecha = now('UTC')->subDay()->format('Y-m-d\TH:i:s');
    $mongo->selectCollection('productos')->insertOne(['_id' => $id, 'nombre' => 'Historial de precisión', 'activo' => true]);
    $mongo->selectCollection('precios')->insertMany([
        ['_id' => 1900000000, 'producto_id' => $id, 'valor' => 100, 'fecha_hora' => $fecha.'.123100Z'],
        ['_id' => 1899999999, 'producto_id' => $id, 'valor' => 200, 'fecha_hora' => $fecha.'.123900+00:00'],
    ]);

    $pagina = $this->get(route('productos.historial', ['id' => (string) $id, 'periodo' => 'sin-validez']))
        ->assertOk()->viewData('historial');
    expect($pagina->getCollection()->pluck('valor')->all())->toEqual([200, 100]);
});

test('web, API y administración buscan caracteres especiales y Unicode como texto literal', function () {
    $productos = DB::connection('mongodb')->getCollection('productos');
    $literal = 'Artículo .*[%_] 🙂';
    $productos->insertMany([
        ['nombre' => $literal, 'activo' => true],
        ['nombre' => 'Artículo con otro código', 'activo' => true],
    ]);

    $this->get(route('productos.index', ['buscar' => '.*[%_]']))
        ->assertOk()->assertSee($literal)->assertDontSee('Artículo con otro código');
    $this->getJson(route('api.productos.index', ['buscar' => '%_']))
        ->assertOk()->assertJsonPath('total', 1)->assertJsonPath('data.0.nombre', $literal);
    $this->getJson(route('api.productos.index', ['buscar' => "a\0b"]))
        ->assertUnprocessable()->assertJsonValidationErrors('buscar');

    $this->actingAs(User::factory()->create(['rol' => ['nombre' => 'administrador']]));
    $listado = $this->get(route('admin.productos.index', ['buscar' => '🙂']))->assertOk()->viewData('productos');
    expect($listado->total())->toBe(1)
        ->and($listado->getCollection()->first()->nombre)->toBe($literal);
});

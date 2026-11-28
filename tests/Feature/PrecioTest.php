<?php

use App\Models\Precio;
use App\Models\Producto;
use App\Models\Sucursal;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

beforeEach(function () {
    $this->producto = Producto::create([
        '_id' => fake()->unique()->numberBetween(1, 2147483647),
        'nombre' => 'Leche de prueba',
        'activo' => true,
    ]);
    $this->sucursal = Sucursal::create([
        '_id' => fake()->unique()->numberBetween(1, 2147483647),
        'nombre' => 'Sucursal de prueba',
        'comuna' => 'Santiago',
        'activo' => true,
    ]);
    $this->usuario = User::factory()->create();
    $this->registro = route('productos.precios.store', ['id' => $this->producto->getKey()]);
});

test('el historial público muestra el precio sin publicar el correo del autor', function () {
    $this->actingAs($this->usuario)
        ->post($this->registro, ['id_sucursal' => $this->sucursal->getKey(), 'valor' => '1290'])
        ->assertSessionHasNoErrors();

    $precio = Precio::where('producto_id', $this->producto->getKey())->sole();
    expect($precio->usuario_id)->toBe($this->usuario->getKey())
        ->and(data_get($precio->sucursal, '_id') ?? data_get($precio->sucursal, 'id'))->toBe($this->sucursal->getKey())
        ->and((string) $precio->getRawOriginal('valor'))->toBe('1290.00');

    $this->post(route('logout'));
    $this->assertGuest();
    $this->get(route('productos.historial', ['id' => $this->producto->getKey()]))
        ->assertOk()
        ->assertSee('Sucursal de prueba')
        ->assertSee('1.290')
        ->assertDontSee($this->usuario->correo);
});

test('el formulario y el registro comparten el máximo configurable en pesos enteros', function () {
    config(['precios.maximo_clp' => 2500]);

    $this->actingAs($this->usuario)
        ->get(route('productos.show', ['id' => $this->producto->getKey()]))
        ->assertOk()
        ->assertSee('max="2500"', false);

    foreach (['0', '-1', '1.0', '1.5', '1e2', '2501', true] as $valor) {
        $this->postJson($this->registro, ['id_sucursal' => $this->sucursal->getKey(), 'valor' => $valor])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('valor');
    }

    expect(Precio::where('producto_id', $this->producto->getKey())->count())->toBe(0);

    foreach (['1', '2500'] as $valor) {
        $this->post($this->registro, ['id_sucursal' => $this->sucursal->getKey(), 'valor' => $valor])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('productos.show', ['id' => $this->producto->getKey()]));
    }

    expect(Precio::where('producto_id', $this->producto->getKey())->count())->toBe(2);
});

test('el límite de registro es por cuenta y no bloquea a otro usuario de la misma sucursal', function () {
    config(['precios.reportes_por_minuto' => 2]);
    $datos = ['id_sucursal' => $this->sucursal->getKey(), 'valor' => '1290'];

    $this->actingAs($this->usuario)->post($this->registro, $datos)->assertRedirect();
    $this->post($this->registro, array_replace($datos, ['valor' => '1300']))->assertRedirect();
    $this->post($this->registro, $datos)->assertTooManyRequests();

    $otroUsuario = User::factory()->create();
    $this->actingAs($otroUsuario)->post($this->registro, $datos)->assertSessionHasNoErrors()->assertRedirect();

    expect(Precio::where('producto_id', $this->producto->getKey())->count())->toBe(3);
    $this->travel(61)->seconds();
    $this->actingAs($this->usuario)->post($this->registro, array_replace($datos, ['valor' => '1400']))->assertSessionHasNoErrors()->assertRedirect();
});

test('el registro rechaza productos y sucursales inactivos sin guardar reportes', function () {
    $datos = ['id_sucursal' => $this->sucursal->getKey(), 'valor' => '1290'];

    $this->post($this->registro, $datos)->assertRedirect(route('login'));

    $this->actingAs($this->usuario);
    $this->producto->update(['activo' => false]);
    $this->post($this->registro, $datos)->assertNotFound();

    $this->producto->update(['activo' => true]);
    $this->sucursal->update(['activo' => false]);
    $this->post($this->registro, $datos)->assertNotFound();

    expect(Precio::where('producto_id', $this->producto->getKey())->count())->toBe(0);
});

test('la ventana de duplicados se mide desde el último reporte aceptado y permite cambiar el importe', function () {
    config(['precios.duplicados_minutos' => 5]);
    $this->freezeSecond();
    $this->actingAs($this->usuario);
    $datos = ['id_sucursal' => $this->sucursal->getKey(), 'valor' => '1290'];
    $detalle = route('productos.show', ['id' => $this->producto->getKey()]);
    $this->post($this->registro, $datos)->assertSessionHasNoErrors();

    $this->travel(299)->seconds();
    $this->from($detalle)->post($this->registro, $datos)
        ->assertRedirect($detalle)
        ->assertSessionHasErrors([
            'valor' => 'Ya registraste este importe para este producto y sucursal en los últimos 5 minutos.',
        ]);

    $this->post($this->registro, array_replace($datos, ['valor' => '1390']))
        ->assertSessionHasNoErrors();

    $this->travel(1)->seconds();
    $this->post($this->registro, $datos)->assertSessionHasNoErrors();
    expect(Precio::where('producto_id', $this->producto->getKey())->count())->toBe(3);
});

test('la duración del bloqueo de duplicados se puede configurar', function () {
    config(['precios.duplicados_minutos' => 2]);
    $this->freezeSecond();
    $this->actingAs($this->usuario);
    $datos = ['id_sucursal' => $this->sucursal->getKey(), 'valor' => '1290'];

    $this->post($this->registro, $datos)->assertSessionHasNoErrors();
    $this->travel(119)->seconds();
    $this->postJson($this->registro, $datos)->assertUnprocessable()->assertJsonValidationErrors('valor');
    $this->travel(1)->seconds();
    $this->post($this->registro, $datos)->assertSessionHasNoErrors();
});

test('dos transacciones concurrentes no pueden avanzar con el mismo contador', function () {
    $conexion = DB::connection('mongodb');
    $contadores = $conexion->getCollection('contadores');
    $datos = ['id_sucursal' => $this->sucursal->getKey(), 'valor' => '1290'];
    $this->actingAs($this->usuario);

    Event::listen('eloquent.creating: '.Precio::class, function () use ($conexion, $contadores) {
        $competidora = $conexion->getClient()->startSession();
        $competidora->startTransaction();

        try {
            $contadores->updateOne(['_id' => 'precios'], ['$inc' => ['secuencia' => 1]], ['session' => $competidora]);
            $this->fail('La segunda sesión no debe poder avanzar mientras la primera escribe.');
        } catch (\MongoDB\Driver\Exception\RuntimeException $e) {
            expect($e->hasErrorLabel('TransientTransactionError'))->toBeTrue();
        } finally {
            if ($competidora->isInTransaction()) {
                $competidora->abortTransaction();
            }
            $competidora->endSession();
        }
    });

    $this->post($this->registro, $datos)->assertSessionHasNoErrors();
    $this->postJson($this->registro, $datos)->assertUnprocessable()->assertJsonValidationErrors('valor');
    expect(Precio::where('producto_id', $this->producto->getKey())->count())->toBe(1);
});

test('un fallo del contador antes de intentar guardar permite reintentar', function () {
    $contadores = DB::connection('mongodb')->getCollection('contadores');
    $filtro = ['_id' => 'precios'];
    $original = $contadores->findOne($filtro);
    $contadores->updateOne($filtro, ['$set' => ['secuencia' => 'contador inválido']], ['upsert' => true]);

    $this->actingAs($this->usuario);
    $datos = ['id_sucursal' => $this->sucursal->getKey(), 'valor' => '1290'];

    try {
        $this->postJson($this->registro, $datos)->assertServiceUnavailable();
        expect(Precio::where('producto_id', $this->producto->getKey())->count())->toBe(0);
    } finally {
        $contadores->updateOne($filtro, ['$set' => ['secuencia' => $original['secuencia'] ?? 0]]);
    }

    $this->post($this->registro, $datos)->assertSessionHasNoErrors()->assertRedirect();
    expect(Precio::where('producto_id', $this->producto->getKey())->count())->toBe(1);
});

test('un fallo después de insertar y antes del commit revierte el precio y el contador', function () {
    $contadores = DB::connection('mongodb')->getCollection('contadores');
    $anterior = $contadores->findOne(['_id' => 'precios'])['secuencia'] ?? 0;
    $fallar = true;
    Event::listen('eloquent.created: '.Precio::class, function () use (&$fallar) {
        if ($fallar) {
            $fallar = false;

            throw new RuntimeException('Fallo simulado antes del commit');
        }
    });

    $this->actingAs($this->usuario);
    $datos = ['id_sucursal' => $this->sucursal->getKey(), 'valor' => '1290'];
    $this->postJson($this->registro, $datos)->assertInternalServerError();
    expect(Precio::where('producto_id', $this->producto->getKey())->count())->toBe(0)
        ->and($contadores->findOne(['_id' => 'precios'])['secuencia'])->toBe($anterior);

    $this->post($this->registro, $datos)->assertSessionHasNoErrors()->assertRedirect();
    expect(Precio::where('producto_id', $this->producto->getKey())->count())->toBe(1)
        ->and($contadores->countDocuments(['_id' => ['$regex' => '^reporte-precio:']]))->toBe(0);
});

test('un resultado incierto de commit reintenta la confirmación sin insertar otra vez', function () {
    $admin = DB::connection('mongodb')->getDatabase('admin');
    $admin->command([
        'configureFailPoint' => 'failCommand',
        'mode' => ['times' => 2],
        'data' => [
            'failCommands' => ['commitTransaction'],
            'writeConcernError' => ['code' => 64, 'errmsg' => 'Confirmación simulada incierta'],
            'errorLabels' => ['UnknownTransactionCommitResult'],
        ],
    ])->toArray();

    $inserciones = 0;
    Event::listen('eloquent.created: '.Precio::class, function () use (&$inserciones) {
        $inserciones++;
    });

    try {
        $this->actingAs($this->usuario);
        $datos = ['id_sucursal' => $this->sucursal->getKey(), 'valor' => '1290'];
        $this->post($this->registro, $datos)->assertSessionHasNoErrors()->assertRedirect();
        $this->postJson($this->registro, $datos)->assertUnprocessable()->assertJsonValidationErrors('valor');

        expect($inserciones)->toBe(1)
            ->and(Precio::where('producto_id', $this->producto->getKey())->count())->toBe(1);
    } finally {
        $admin->command(['configureFailPoint' => 'failCommand', 'mode' => 'off'])->toArray();
    }
});


test('un conflicto transitorio reintenta la transacción completa y guarda un solo precio', function () {
    $admin = DB::connection('mongodb')->getDatabase('admin');
    $admin->command([
        'configureFailPoint' => 'failCommand',
        'mode' => ['times' => 1],
        'data' => [
            'failCommands' => ['findAndModify'],
            'errorCode' => 112,
            'errorLabels' => ['TransientTransactionError'],
        ],
    ])->toArray();

    try {
        $this->actingAs($this->usuario)
            ->post($this->registro, ['id_sucursal' => $this->sucursal->getKey(), 'valor' => '1290'])
            ->assertSessionHasNoErrors()->assertRedirect();
        expect(Precio::where('producto_id', $this->producto->getKey())->count())->toBe(1);
    } finally {
        $admin->command(['configureFailPoint' => 'failCommand', 'mode' => 'off'])->toArray();
    }
});

test('un commit que sigue incierto informa al usuario y el reenvío no duplica lo ya confirmado', function () {
    $conexion = DB::connection('mongodb');
    $admin = $conexion->getDatabase('admin');
    $admin->command([
        'configureFailPoint' => 'failCommand',
        'mode' => ['times' => 2],
        'data' => [
            'failCommands' => ['commitTransaction'],
            'writeConcernError' => ['code' => 50, 'errmsg' => 'Tiempo de confirmación simulado'],
            'errorLabels' => ['UnknownTransactionCommitResult'],
        ],
    ])->toArray();

    $this->actingAs($this->usuario);
    $datos = ['id_sucursal' => $this->sucursal->getKey(), 'valor' => '1290'];
    try {
        $this->postJson($this->registro, $datos)
            ->assertServiceUnavailable()
            ->assertJsonPath('message', 'No pudimos confirmar el resultado. Revisa el historial antes de volver a enviar el precio.');
        expect(Precio::where('producto_id', $this->producto->getKey())->count())->toBe(1);
    } finally {
        $admin->command(['configureFailPoint' => 'failCommand', 'mode' => 'off'])->toArray();
    }

    $this->postJson($this->registro, $datos)->assertUnprocessable()->assertJsonValidationErrors('valor');
    expect(Precio::where('producto_id', $this->producto->getKey())->count())->toBe(1)
        ->and($conexion->getCollection('contadores')->countDocuments(['_id' => ['$regex' => '^reporte-precio:']]))->toBe(0);
});

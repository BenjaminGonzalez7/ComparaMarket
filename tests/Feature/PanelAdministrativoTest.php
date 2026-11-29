<?php

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use MongoDB\BSON\ObjectId;
use Symfony\Component\Process\Process;

test('todas las rutas administrativas rechazan invitados, usuarios normales y roles no válidos', function () {
    $rutas = [];
    foreach (['productos', 'sucursales'] as $modulo) {
        foreach (['index' => 'GET', 'create' => 'GET', 'store' => 'POST', 'edit' => 'GET', 'update' => 'PUT', 'estado' => 'PATCH'] as $accion => $metodo) {
            $nombre = "admin.$modulo.$accion";
            $rutas[] = [$metodo, route($nombre, in_array($accion, ['edit', 'update', 'estado']) ? '83' : [])];
        }
    }

    foreach ($rutas as [$metodo, $url]) {
        $this->call($metodo, $url)->assertRedirect(route('login'));
    }

    foreach ([['nombre' => 'usuario'], ['nombre' => 'Administrador'], 'administrador'] as $rol) {
        $this->actingAs(User::factory()->make(['rol' => $rol]));
        foreach ($rutas as [$metodo, $url]) {
            $this->call($metodo, $url)->assertForbidden();
        }
    }
});

test('las altas y ediciones administrativas ignoran campos protegidos y validan relaciones', function () {
    $this->actingAs(User::factory()->create(['rol' => ['nombre' => 'administrador']]));
    $this->get(route('admin.productos.create'))->assertOk();
    $this->get(route('admin.sucursales.create'))->assertOk();

    $mongo = DB::connection('mongodb')->getDatabase();
    $extra = ['_id' => 999, 'activo' => false, 'rol' => ['nombre' => 'administrador']];
    $codigo = 'ADMIN-'.Str::uuid();
    $producto = [
        'nombre' => 'Producto del panel', 'codigo_barra' => $codigo,
        'modo_categoria' => 'nueva', 'nueva_categoria' => 'Categoría '.Str::uuid(),
    ];
    $this->post(route('admin.productos.store'), $producto + $extra + ['categoria' => ['_id' => 999]])
        ->assertSessionHasNoErrors()->assertRedirect(route('admin.productos.index'));
    $productos = $mongo->selectCollection('productos');
    $original = $productos->findOne(['codigo_barra' => $codigo]);
    expect($original['_id'])->not->toBe(999);
    expect($original['activo'])->toBeTrue()->and(isset($original['rol']))->toBeFalse();
    expect($original['categoria']['_id'])->not->toBe(999);

    $edicion = ['nombre' => 'Producto editado', 'codigo_barra' => $codigo, 'id_categoria' => $original['categoria']['_id']];
    $url = route('admin.productos.update', $original['_id']);
    $this->put($url, array_replace($edicion, ['id_categoria' => 999999999]))
        ->assertRedirect()->assertSessionHasErrors('id_categoria');
    $this->put($url, $edicion + $extra + ['categoria' => ['_id' => 999]])
        ->assertSessionHasNoErrors()->assertRedirect(route('admin.productos.index'));
    $editado = $productos->findOne(['_id' => $original['_id']]);
    expect($editado['nombre'])->toBe('Producto editado')->and($editado['activo'])->toBeTrue();
    expect($editado['categoria']['_id'])->toBe($original['categoria']['_id']);

    $sucursal = ['nombre' => 'Sucursal del panel', 'direccion' => 'Ruta 400', 'comuna' => 'Santiago', 'cadena_id' => 1];
    $this->postJson(route('admin.sucursales.store'), [])
        ->assertUnprocessable()->assertJsonValidationErrors(['nombre', 'direccion', 'comuna', 'cadena_id']);
    $this->post(route('admin.sucursales.store'), $sucursal + $extra + ['cadena' => ['_id' => 999]])
        ->assertSessionHasNoErrors()->assertRedirect(route('admin.sucursales.index'));
    $sucursales = $mongo->selectCollection('sucursales');
    $original = $sucursales->findOne(['nombre' => $sucursal['nombre']]);
    expect($original['_id'])->not->toBe(999);
    expect($original['activo'])->toBeTrue()->and(isset($original['rol']))->toBeFalse();
    expect($original['cadena']['_id'])->toBe(1);

    $url = route('admin.sucursales.update', $original['_id']);
    $this->putJson($url, array_replace($sucursal, ['cadena_id' => 999]))
        ->assertUnprocessable()->assertJsonValidationErrors('cadena_id');
    $this->put($url, array_replace($sucursal, ['cadena_id' => 2]) + $extra + ['cadena' => ['_id' => 999]])
        ->assertSessionHasNoErrors()->assertRedirect(route('admin.sucursales.index'));
    $editada = $sucursales->findOne(['_id' => $original['_id']]);
    expect($editada['cadena']['_id'])->toBe(2)->and($editada['activo'])->toBeTrue();
});

test('el estado explícito es idempotente, valida su valor y conserva los filtros', function (string $modulo) {
    $this->actingAs(User::factory()->create(['rol' => ['nombre' => 'administrador']]));
    $id = new ObjectId;
    $coleccion = DB::connection('mongodb')->getCollection($modulo);
    $coleccion->insertOne(['_id' => $id, 'nombre' => 'Registro de estado', 'activo' => true]);
    $filtros = ['buscar' => 'Registro', 'estado' => 'todos', 'page' => '2'];
    $url = route("admin.$modulo.estado", ['id' => (string) $id, 'tipo_id' => 'oid'] + $filtros);
    $retorno = route("admin.$modulo.index", $filtros);

    $this->get($url)->assertMethodNotAllowed();
    foreach ([[], ['activo' => 'incorrecto'], ['activo' => ['1']]] as $datos) {
        $this->patchJson($url, $datos)->assertUnprocessable()->assertJsonValidationErrors('activo');
    }
    expect($coleccion->findOne(['_id' => $id])['activo'])->toBeTrue();

    foreach (['0', '0', '1', '1'] as $estado) {
        $this->patch($url, ['activo' => $estado])->assertSessionHasNoErrors()->assertRedirect($retorno);
        expect($coleccion->findOne(['_id' => $id])['activo'])->toBe((bool) $estado);
    }

    $this->get(route("admin.$modulo.index", ['buscar' => 'Registro']))
        ->assertOk()->assertSee('name="activo" value="0"', false);
})->with(['productos', 'sucursales']);

test('el panel rechaza los identificadores ambiguos y actualiza solo el tipo BSON seleccionado', function (string $modulo) {
    $this->actingAs(User::factory()->create(['rol' => ['nombre' => 'administrador']]));
    $coleccion = DB::connection('mongodb')->getCollection($modulo);
    $id = new ObjectId;
    $coleccion->insertMany([
        ['_id' => $id, 'nombre' => 'Registro nativo', 'activo' => true],
        ['_id' => (string) $id, 'nombre' => 'Registro textual', 'activo' => true],
    ]);
    $texto = rtrim(strtr(base64_encode((string) $id), '+/', '-_'), '=');
    $legacy = ['id' => (string) $id];
    $exacto = ['id' => $texto, 'tipo_id' => 'texto'];

    $this->get(route("admin.$modulo.edit", $legacy))->assertNotFound();
    $this->putJson(route("admin.$modulo.update", $legacy), ['nombre' => 'Edición ambigua'])->assertNotFound();
    $this->patchJson(route("admin.$modulo.estado", $legacy), ['activo' => false])->assertNotFound();
    $this->get(route("admin.$modulo.edit", ['id' => 'no-es-objectid', 'tipo_id' => 'oid']))->assertNotFound();
    $this->get(route("admin.$modulo.edit", ['id' => '_w', 'tipo_id' => 'texto']))->assertNotFound();
    $this->get(route("admin.$modulo.edit", ['id' => 'inexistente']))->assertNotFound();
    $this->get(route("admin.$modulo.edit", $exacto))->assertOk()->assertSee('Registro textual');
    $this->patch(route("admin.$modulo.estado", $exacto), ['activo' => '0'])
        ->assertSessionHasNoErrors()->assertRedirect(route("admin.$modulo.index"));

    expect($coleccion->findOne(['_id' => (string) $id])['activo'])->toBeFalse()
        ->and($coleccion->findOne(['_id' => $id])['activo'])->toBeTrue();
})->with(['productos', 'sucursales']);

test('las escrituras del panel requieren un token CSRF válido', function () {
    $this->app->instance(PreventRequestForgery::class, new class ($this->app, $this->app['encrypter']) extends PreventRequestForgery
    {
        protected function runningUnitTests(): bool
        {
            return false;
        }
    });

    $this->actingAs(User::factory()->create(['rol' => ['nombre' => 'administrador']]));
    $id = new ObjectId;
    $sucursales = DB::connection('mongodb')->getCollection('sucursales');
    $sucursales->insertOne(['_id' => $id, 'nombre' => 'Sucursal con CSRF', 'activo' => true]);
    $ruta = route('admin.sucursales.estado', (string) $id);
    $token = Str::random(40);
    $this->withSession(['_token' => $token]);

    $this->patch($ruta, ['activo' => '0'])->assertStatus(419);
    $this->patch($ruta, ['activo' => '0', '_token' => Str::random(40)])->assertStatus(419);
    expect($sucursales->findOne(['_id' => $id])['activo'])->toBeTrue();
    $this->patch($ruta, ['activo' => '0', '_token' => $token])->assertRedirect(route('admin.sucursales.index'));
    expect($sucursales->findOne(['_id' => $id])['activo'])->toBeFalse();
});

test('dos administradores pueden enviar simultáneamente la misma desactivación sin invertir el estado', function () {
    $primero = User::factory()->create(['rol' => ['nombre' => 'administrador']]);
    $segundo = User::factory()->create(['rol' => ['nombre' => 'administrador']]);
    $productos = DB::connection('mongodb')->getCollection('productos');
    $id = new ObjectId;
    $productos->insertOne(['_id' => $id, 'nombre' => 'Producto con solicitudes simultáneas', 'activo' => true]);
    $inicio = microtime(true) + 1.5;

    $codigo = <<<'PHP'
require 'tests/bootstrap.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$user = App\Models\User::query()->where('correo', $argv[1])->firstOrFail();
$app['auth']->guard('web')->setUser($user);
$request = Illuminate\Http\Request::create($argv[2], 'PATCH', ['activo' => '0']);
usleep(max(0, (int) (((float) $argv[3] - microtime(true)) * 1000000)));
$response = $app->make(Illuminate\Contracts\Http\Kernel::class)->handle($request);
echo $response->getStatusCode(), ' ', $response->headers->get('Location');
PHP;
    $procesos = [];
    foreach ([$primero, $segundo] as $admin) {
        $procesos[] = $proceso = new Process([
            PHP_BINARY, '-c', php_ini_loaded_file(), '-r', $codigo, $admin->correo,
            route('admin.productos.estado', ['id' => (string) $id, 'tipo_id' => 'oid']), (string) $inicio,
        ], base_path(), timeout: 20);
        $proceso->start();
    }

    foreach ($procesos as $proceso) {
        $proceso->wait();
        expect($proceso->isSuccessful())->toBeTrue()
            ->and($proceso->getOutput())->toBe('302 '.route('admin.productos.index'));
    }
    expect($productos->findOne(['_id' => $id])['activo'])->toBeFalse();
});

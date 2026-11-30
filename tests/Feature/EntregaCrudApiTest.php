<?php

use App\Models\Rol;
use App\Models\Sucursal;
use App\Models\User;
use App\Models\UsuarioSql;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

test('el CRUD REST de sucursales utiliza permisos web y baja lógica', function () {
    $ruta = '/api/admin/sucursales';
    $datos = ['nombre' => 'Sucursal '.Str::uuid(), 'direccion' => 'Calle 10', 'comuna' => 'Santiago', 'cadena_id' => 2];
    $this->postJson($ruta, $datos)->assertUnauthorized();
    $this->actingAs(User::factory()->create(['rol' => ['nombre' => 'usuario']]))
        ->postJson($ruta, $datos)->assertForbidden();
    $this->deleteJson($ruta.'/1')->assertForbidden();

    $this->actingAs(User::factory()->create(['rol' => ['nombre' => 'administrador']]));
    $this->postJson($ruta, [])->assertUnprocessable()->assertJsonValidationErrors(['nombre', 'cadena_id']);
    $alta = $this->postJson($ruta, $datos + ['_id' => -1, 'activo' => false])->assertCreated()
        ->assertJsonPath('data.activo', true);
    $id = $alta->json('data.id');
    expect((int) $id)->toBeGreaterThan(0);
    $detalle = $ruta.'/'.$id.'?tipo_id=entero';
    $this->getJson($detalle)->assertOk()->assertJsonPath('data.nombre', $datos['nombre']);
    $this->putJson($detalle, array_replace($datos, ['direccion' => 'Calle 20']))
        ->assertOk()->assertJsonPath('data.direccion', 'Calle 20');
    $this->getJson($ruta.'/invalido?tipo_id=entero')->assertNotFound();
    $this->deleteJson($detalle)->assertNoContent();
    $this->deleteJson($detalle)->assertNoContent();
    $this->getJson($detalle)->assertOk()->assertJsonPath('data.activo', false);
    $this->getJson('/api/sucursales')->assertOk()->assertJsonMissing(['nombre' => $datos['nombre']]);
    expect(Sucursal::whereRaw(['_id' => (int) $id])->exists())->toBeTrue();
});

test('solo un administrador SQL puede gestionar cuentas SQL estándar con su JWT', function () {
    DB::setDefaultConnection('mongodb');
    $this->artisan('migrate', [
        '--database' => 'sqlite',
        '--path' => 'database/migrations/2026_09_27_224336_create_comparamarket_tables.php',
    ])->assertSuccessful();

    $admin = Rol::create(['nombre' => 'administrador']);
    $estandar = Rol::create(['nombre' => 'usuario']);
    $clave = Str::random(24);
    $credenciales = ['correo' => 'admin-demo@example.test', 'contrasena' => $clave];
    $administrador = UsuarioSql::create(array_replace($credenciales, ['contrasena' => Hash::make($clave), 'id_rol' => $admin->getKey()]));
    $normal = UsuarioSql::create(['correo' => 'normal-demo@example.test', 'contrasena' => Hash::make($clave), 'id_rol' => $estandar->getKey()]);
    $ruta = '/api/sql/usuarios';
    $login = '/api/auth/sql/login';

    $this->getJson($ruta)->assertUnauthorized();
    $tokenNormal = $this->postJson($login, array_replace($credenciales, ['correo' => $normal->correo]))->assertOk()->json('access_token');
    $this->getJson($ruta, ['Authorization' => 'Bearer '.$tokenNormal])->assertForbidden();
    $this->postJson($ruta, [], ['Authorization' => 'Bearer '.$tokenNormal])->assertForbidden();
    $tokenAdmin = $this->postJson($login, $credenciales)->assertOk()->json('access_token');
    $headers = ['Authorization' => 'Bearer '.$tokenAdmin];

    $this->getJson($ruta.'/'.$administrador->getKey(), $headers)->assertNotFound();
    $this->deleteJson($ruta.'/'.$administrador->getKey(), [], $headers)->assertNotFound();
    $this->getJson($ruta.'/2147483648', $headers)->assertNotFound();
    $this->postJson($ruta, ['correo' => 'inválido', 'contrasena' => 'corta', 'id_rol' => $admin->getKey()], $headers)
        ->assertUnprocessable()->assertJsonValidationErrors(['correo', 'contrasena', 'id_rol']);

    $datos = ['correo' => 'NUEVA@example.test', 'contrasena' => $clave, 'contrasena_confirmation' => $clave];
    $alta = $this->postJson($ruta, $datos, $headers)->assertCreated()->assertJsonPath('data.correo', 'nueva@example.test');
    $id = $alta->json('data.id_usuario');
    expect(Hash::check($clave, UsuarioSql::findOrFail($id)->getAuthPassword()))->toBeTrue();
    $this->postJson($ruta, $datos, $headers)->assertUnprocessable()->assertJsonValidationErrors('correo');
    $this->getJson($ruta, $headers)->assertOk()->assertJsonMissing(['correo' => $administrador->correo]);
    $this->getJson($ruta.'/'.$id, $headers)->assertOk()->assertJsonMissingPath('data.contrasena');
    $nuevaClave = Str::random(24);
    $this->patchJson($ruta.'/'.$id, [
        'correo' => 'editada@example.test', 'contrasena' => $nuevaClave, 'contrasena_confirmation' => $nuevaClave,
    ], $headers)->assertOk()->assertJsonPath('data.correo', 'editada@example.test');
    expect(Hash::check($nuevaClave, UsuarioSql::findOrFail($id)->getAuthPassword()))->toBeTrue();
    $this->deleteJson($ruta.'/'.$id, [], $headers)->assertNoContent();
    $this->getJson($ruta.'/'.$id, $headers)->assertNotFound();
    expect(UsuarioSql::find($id))->toBeNull();
});

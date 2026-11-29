<?php

use App\Models\Rol;
use App\Models\User;
use App\Models\UsuarioSql;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

test('MongoDB web registration and password reset are independent of SQL bearer authentication', function () {
    config(['jwt.secret' => bin2hex(random_bytes(32))]);
    Notification::fake();

    $email = Str::uuid().'@example.test';
    $original = Str::random(24);
    $replacement = Str::random(24);
    $sqlPassword = Str::random(24);

    $this->post(route('register.store'), [
        'correo' => $email,
        'password' => $original,
        'password_confirmation' => $original,
    ])->assertSessionHasNoErrors()->assertRedirect(route('home'));

    $web = User::where('correo', $email)->firstOrFail();
    $this->assertAuthenticatedAs($web);
    expect(is_int($web->getKey()))->toBeTrue()
        ->and($web->esAdministrador())->toBeFalse()
        ->and(Hash::check($original, $web->getAuthPassword()))->toBeTrue();

    $this->post(route('logout'))->assertRedirect(route('home'));
    $this->assertGuest();

    $resetMigration = require database_path('migrations/0001_01_01_000000_create_users_table.php');
    $resetMigration->up();

    DB::setDefaultConnection('mongodb');
    $this->artisan('migrate', [
        '--database' => 'sqlite',
        '--path' => 'database/migrations/2026_09_27_224336_create_comparamarket_tables.php',
    ])->assertSuccessful();
    expect(DB::getDefaultConnection())->toBe('mongodb')
        ->and((new Rol)->getConnectionName())->toBe('sqlite')
        ->and((new UsuarioSql)->getConnectionName())->toBe('sqlite');

    $role = Rol::create(['nombre' => 'usuario']);
    $sql = UsuarioSql::create([
        'correo' => $email,
        'contrasena' => Hash::make($sqlPassword),
        'id_rol' => $role->getKey(),
    ]);

    $this->post(route('password.email'), ['correo' => $email])->assertSessionHasNoErrors();
    $notification = Notification::sent($web, ResetPassword::class)->sole();

    $this->post(route('password.update'), [
        'correo' => $email,
        'token' => $notification->token,
        'password' => $replacement,
        'password_confirmation' => $replacement,
    ])->assertSessionHasNoErrors()->assertRedirect(route('login'));

    $this->postJson(route('login.store'), ['correo' => $email, 'password' => $original])
        ->assertUnprocessable();
    $this->postJson(route('login.store'), ['correo' => $email, 'password' => $sqlPassword])
        ->assertUnprocessable();
    $this->post(route('login.store'), ['correo' => $email, 'password' => $replacement])
        ->assertSessionHasNoErrors()->assertRedirect(route('home'));
    $this->assertAuthenticatedAs($web);

    $this->getJson(route('api.auth.sql.me'))->assertUnauthorized();
    $this->post(route('logout'))->assertRedirect(route('home'));
    Auth::forgetGuards();

    $this->postJson(route('api.auth.sql.login'), ['correo' => $email, 'contrasena' => $replacement])
        ->assertUnauthorized();
    $response = $this->postJson(route('api.auth.sql.login'), ['correo' => $email, 'contrasena' => $sqlPassword])
        ->assertOk();
    $this->withToken($response->json('access_token'))
        ->getJson(route('api.auth.sql.me'))
        ->assertOk()
        ->assertJsonPath('id_usuario', $sql->getKey());
    $this->assertGuest('web');
});

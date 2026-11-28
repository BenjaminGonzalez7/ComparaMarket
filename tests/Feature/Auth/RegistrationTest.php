<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $this->get(route('register'))->assertOk();
});

test('Fortify signs in the registered user and returns to the product', function () {
    $password = Str::random(24);
    $user = new User([
        '_id' => 12,
        'correo' => 'account@example.test',
        'contrasena' => Hash::make($password),
    ]);

    $this->mock(CreatesNewUsers::class)
        ->shouldReceive('create')
        ->once()
        ->withArgs(fn (array $input) => $input['correo'] === $user->correo
            && $input['password'] === $password
            && $input['password_confirmation'] === $password)
        ->andReturn($user);

    $this->post(route('register.store'), [
        'correo' => $user->correo,
        'password' => $password,
        'password_confirmation' => $password,
        'return_product' => '42',
    ])->assertSessionHasNoErrors()
        ->assertRedirect(route('productos.show', ['id' => '42']))
        ->assertSessionHas('abrir_registro_precio', true);

    $this->assertAuthenticatedAs($user);
});

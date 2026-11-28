<?php

use App\Models\User;
use Laravel\Fortify\Features;

test('login screen can be rendered', function () {
    $response = $this->get(route('login'));

    $response->assertOk();
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'correo' => $user->correo,
        'password' => 'password',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('home'));

    $this->assertAuthenticated();
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'correo' => $user->correo,
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors();

    $this->assertGuest();
});

test('users with two factor enabled are redirected to two factor challenge', function () {
    $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());

    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]);

    $user = User::factory()->withTwoFactor()->create();

    $response = $this->post(route('login.store'), [
        'correo' => $user->correo,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('two-factor.login'));
    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->make(['_id' => 12]);

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('home'));

    $this->assertGuest();
});
test('Fortify limits login attempts by normalized email and IP', function () {
    \Laravel\Fortify\Fortify::authenticateUsing(fn () => null);

    foreach (range(1, 5) as $attempt) {
        $correo = $attempt % 2 ? 'RATE@example.test' : 'rate@example.test';
        $this->postJson(route('login.store'), ['correo' => $correo, 'password' => 'invalid'])
            ->assertUnprocessable();
    }

    $this->postJson(route('login.store'), ['correo' => 'rate@example.test', 'password' => 'invalid'])
        ->assertTooManyRequests();
    $this->postJson(route('login.store'), ['correo' => 'other@example.test', 'password' => 'invalid'])
        ->assertUnprocessable();
    $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.20'])
        ->postJson(route('login.store'), ['correo' => 'rate@example.test', 'password' => 'invalid'])
        ->assertUnprocessable();
});

<?php

use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

test('Fortify sends a reset link and only replaces the authentication hash when the token and input are valid', function () {
    Notification::fake();
    config([
        'app.url' => 'https://comparamarket.example',
        'auth.providers.users.driver' => 'isolated-test',
        'auth.passwords.users.connection' => 'sqlite',
        'database.default' => 'sqlite',
        'database.connections.sqlite.database' => ':memory:',
        'database.connections.sqlite.url' => null,
    ]);

    Schema::create('password_reset_tokens', function (Blueprint $table) {
        $table->string('email')->primary();
        $table->string('token');
        $table->timestamp('created_at')->nullable();
    });

    $user = Mockery::mock(User::class)->makePartial();
    $user->forceFill(['_id' => 12, 'correo' => 'account@example.test', 'contrasena' => 'test']);
    $user->shouldReceive('save')->twice()->andReturn(true);

    $provider = Mockery::mock(EloquentUserProvider::class);
    $provider->shouldReceive('retrieveByCredentials')
        ->withArgs(fn (array $credentials) => ($credentials['correo'] ?? null) === $user->correo)
        ->andReturn($user);
    Auth::provider('isolated-test', fn () => $provider);

    $this->get(route('password.request'))->assertOk()->assertSee('name="correo"', false);
    $this->post(route('password.email'), ['correo' => $user->correo])->assertSessionHasNoErrors();

    Notification::assertSentTo($user, ResetPassword::class, function ($notification, $channels) use ($user) {
        return $channels === ['mail']
            && $user->routeNotificationFor('mail') === $user->correo
            && $notification->toMail($user)->actionUrl === config('app.url').route('password.reset', [
                'token' => $notification->token,
                'correo' => $user->correo,
            ], false);
    });

    $notification = Notification::sent($user, ResetPassword::class)->sole();
    $this->get(route('password.reset', ['token' => $notification->token, 'correo' => $user->correo]))
        ->assertOk()->assertSee('name="correo"', false)->assertSee($user->correo);

    $password = Str::random(24);
    $input = ['correo' => $user->correo, 'password' => $password, 'password_confirmation' => $password];
    $this->post(route('password.update'), $input + ['token' => Str::random(64)])->assertSessionHasErrors();
    $this->post(route('password.update'), array_replace($input, [
        'token' => $notification->token,
        'password_confirmation' => Str::random(24),
    ]))->assertSessionHasErrors('password');
    expect($user->contrasena === 'test')->toBeTrue();

    $this->post(route('password.update'), $input + ['token' => $notification->token])
        ->assertSessionHasNoErrors()->assertRedirect(route('login'));

    expect(Hash::check($password, $user->getAuthPassword()))->toBeTrue()
        ->and(array_key_exists('password', $user->getAttributes()))->toBeFalse()
        ->and(array_key_exists('remember_token', $user->toArray()))->toBeFalse();
    $this->assertDatabaseCount('password_reset_tokens', 0);
});

test('Fortify confirmation rejects an unrecognized stored password and accepts a valid bcrypt hash', function () {
    $password = Str::random(24);
    $user = new User(['_id' => 12, 'correo' => 'account@example.test', 'contrasena' => 'test']);
    $this->actingAs($user);

    $this->postJson(route('password.confirm.store'), ['password' => $password])->assertUnprocessable();
    $user->contrasena = Hash::make($password);
    $this->postJson(route('password.confirm.store'), ['password' => $password])->assertCreated();
});

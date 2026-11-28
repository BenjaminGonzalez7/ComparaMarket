<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    protected static ?string $password;

    /*
    |--------------------------------------------------------------------------
    | USUARIO DE PRUEBA COMPARAMARKET
    |--------------------------------------------------------------------------
    */

    public function definition(): array
    {
        return [
            '_id' => fake()->unique()->numberBetween(1, 2147483647),
            'correo' => fake()->unique()->safeEmail(),

            'contrasena' => static::$password ??=
                Hash::make('password'),

            'rol' => [
                'nombre' => 'usuario',
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | FUNCIONES DE COMPATIBILIDAD
    |--------------------------------------------------------------------------
    */

    public function unverified(): static
    {
        return $this;
    }

    public function withTwoFactor(): static
    {
        return $this;
    }
}

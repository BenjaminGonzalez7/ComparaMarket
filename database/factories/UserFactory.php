<?php

namespace Database\Factories;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;


/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {

        Rol::firstOrCreate([
            'id_rol' => 1,
        ], [
            'nombre' => 'usuario',
        ]);


        return [
            'correo' => fake()->unique()->safeEmail(),

            'contrasena' => static::$password ??=
                Hash::make('password'),

            'id_rol' => 1,
        ];
    }


    public function unverified(): static
    {
        return $this;
    }


    public function withTwoFactor(): static
    {
        return $this;
    }
}
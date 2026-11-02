<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use MongoDB\Operation\FindOneAndUpdate;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Valida y registra un usuario con ID numérico.
     *
     * @param array<string, string> $input
     */
    public function create(array $input): User
    {
        /*
        |--------------------------------------------------------------------------
        | Validación de datos
        |--------------------------------------------------------------------------
        */

        Validator::make($input, [
            'correo' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique(User::class, 'correo'),
            ],
            'password' => $this->passwordRules(),
        ])->validate();

        /*
        |--------------------------------------------------------------------------
        | Obtener siguiente ID numérico
        |--------------------------------------------------------------------------
        */

        $contador = DB::connection('mongodb')
            ->getMongoDB()
            ->selectCollection('contadores')
            ->findOneAndUpdate(
                ['_id' => 'usuarios'],
                ['$inc' => ['secuencia' => 1]],
                [
                    'returnDocument' => FindOneAndUpdate::RETURN_DOCUMENT_AFTER,
                ]
            );

        if ($contador === null) {
            throw new \RuntimeException(
                'No se encontró el contador de usuarios.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Crear nuevo usuario
        |--------------------------------------------------------------------------
        */

        return User::create([
            '_id' => (int) $contador['secuencia'],

            'correo' => $input['correo'],

            'contrasena' => Hash::make($input['password']),

            'rol' => [
                '_id' => 1,
                'nombre' => 'usuario',
            ],
        ]);
    }
}

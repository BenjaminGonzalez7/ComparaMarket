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
     * Valida y registra un usuario con ID numerico.
     *
     * @param array<string, string> $input
     */
    public function create(array $input): User
    {
        /*
        |--------------------------------------------------------------------------
        | Validar datos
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
        | Obtener colecciones MongoDB
        |--------------------------------------------------------------------------
        */

        $database = DB::connection('mongodb')->getMongoDB();

        $usuarios = $database->selectCollection('usuarios');

        $contadores = $database->selectCollection('contadores');

        /*
        |--------------------------------------------------------------------------
        | Encontrar el mayor ID numerico existente
        |--------------------------------------------------------------------------
        |
        | Ignoramos los ObjectId y buscamos solamente
        | los identificadores numericos.
        |
        */

        $ultimoUsuario = $usuarios->findOne(
            [
                '_id' => [
                    '$type' => 'number',
                ],
            ],
            [
                'sort' => [
                    '_id' => -1,
                ],
                'projection' => [
                    '_id' => 1,
                ],
            ]
        );

        $ultimoId = $ultimoUsuario !== null
            ? (int) $ultimoUsuario['_id']
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Inicializar o actualizar el contador
        |--------------------------------------------------------------------------
        |
        | Si no existe, se crea usando el mayor ID
        | numerico registrado.
        |
        | Si ya existe, nunca se disminuye su valor.
        |
        */

        $contadores->updateOne(
            [
                '_id' => 'usuarios',
            ],
            [
                '$max' => [
                    'secuencia' => $ultimoId,
                ],
            ],
            [
                'upsert' => true,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Obtener el siguiente ID
        |--------------------------------------------------------------------------
        */

        $contador = $contadores->findOneAndUpdate(
            [
                '_id' => 'usuarios',
            ],
            [
                '$inc' => [
                    'secuencia' => 1,
                ],
            ],
            [
                'returnDocument' =>
                    FindOneAndUpdate::RETURN_DOCUMENT_AFTER,
            ]
        );

        if ($contador === null) {
            throw new \RuntimeException(
                'No se pudo generar el ID del usuario.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Crear usuario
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

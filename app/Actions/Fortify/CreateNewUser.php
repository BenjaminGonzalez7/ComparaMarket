<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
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

        return User::create([
            'correo' => $input['correo'],
            'contrasena' => Hash::make($input['password']),
            'rol' => [
                '_id' => 1,
                'nombre' => 'usuario',
            ],
        ]);
    }
}
<?php

namespace App\Console\Commands;

use App\Models\Rol;
use App\Models\UsuarioSql;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CrearUsuarioSql extends Command
{
    protected $signature = 'sql:crear-usuario';

    protected $description = 'Crear un usuario SQL de prueba de forma segura';

    public function handle(): int
    {
        // Solo permitir cuentas de prueba en el entorno local.
        if (
            ! app()->environment('local') ||
            config('database.default') !== 'sqlite'
        ) {
            $this->error('Este comando solo se permite con SQLite local.');

            return self::FAILURE;
        }

        $correo = strtolower(trim(
            (string) $this->ask('Correo del usuario de prueba')
        ));

        if (
            ! filter_var($correo, FILTER_VALIDATE_EMAIL) ||
            strlen($correo) > 150
        ) {
            $this->error('El correo no es valido.');

            return self::FAILURE;
        }

        if (UsuarioSql::where('correo', $correo)->exists()) {
            $this->error('Ya existe un usuario con ese correo.');

            return self::FAILURE;
        }

        $contrasena = $this->secret(
            'Contrasena (minimo 12 caracteres)'
        );

        $confirmacion = $this->secret(
            'Confirma la contrasena'
        );

        if (
            ! is_string($contrasena) ||
            strlen($contrasena) < 12 ||
            $contrasena !== $confirmacion
        ) {
            $this->error(
                'Las contrasenas no coinciden o son demasiado cortas.'
            );

            return self::FAILURE;
        }

        $rol = Rol::where('nombre', 'usuario')->first();

        if (! $rol) {
            $this->error('No existe el rol usuario.');

            return self::FAILURE;
        }

        UsuarioSql::create([
            'correo' => $correo,
            'contrasena' => Hash::make($contrasena),
            'id_rol' => $rol->id_rol,
        ]);

        $this->info('Usuario SQL de prueba creado correctamente.');

        return self::SUCCESS;
    }
}

<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolSeeder extends Seeder
{
    /**
     * Registrar los roles iniciales de ComparaMarket.
     */
    public function run(): void
    {
        Rol::firstOrCreate([
            'nombre' => 'administrador',
        ]);

        Rol::firstOrCreate([
            'nombre' => 'usuario',
        ]);
    }
}

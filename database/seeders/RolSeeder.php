<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('rol')->insertOrIgnore([
            [
                'id_rol' => 1,
                'nombre' => 'usuario',
            ],
            [
                'id_rol' => 2,
                'nombre' => 'administrador',
            ],
        ]);
    }
}
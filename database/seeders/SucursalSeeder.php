<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sucursal;

class SucursalSeeder extends Seeder
{
    public function run(): void
    {
        Sucursal::insert([
            [
                'nombre' => 'Lider Centro',
                'direccion' => 'Av. Principal 123',
                'comuna' => 'Santiago',
                'activo' => true,
            ],
            [
                'nombre' => 'Jumbo Mall',
                'direccion' => 'Av. Costanera 456',
                'comuna' => 'Viña del Mar',
                'activo' => true,
            ],
            [
                'nombre' => 'Santa Isabel Norte',
                'direccion' => 'Calle Norte 789',
                'comuna' => 'Quilpué',
                'activo' => true,
            ],
        ]);
    }
}
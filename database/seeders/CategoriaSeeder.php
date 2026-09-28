<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        Categoria::insert([
            [
                'nombre' => 'Lacteos',
            ],
            [
                'nombre' => 'Bebidas',
            ],
            [
                'nombre' => 'Snacks',
            ],
            [
                'nombre' => 'Abarrotes',
            ],
        ]);
    }
}
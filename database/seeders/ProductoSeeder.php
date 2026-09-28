<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;
use App\Models\Categoria;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $lacteos = Categoria::where('nombre', 'Lacteos')->first();
        $bebidas = Categoria::where('nombre', 'Bebidas')->first();
        $snacks = Categoria::where('nombre', 'Snacks')->first();
        $abarrotes = Categoria::where('nombre', 'Abarrotes')->first();

        Producto::insert([
            [
                'codigo_barra' => '780000000001',
                'nombre' => 'Leche Entera 1L',
                'marca' => 'Colun',
                'descripcion' => 'Leche entera larga vida',
                'activo' => true,
                'id_categoria' => $lacteos->id_categoria,
            ],
            [
                'codigo_barra' => '780000000002',
                'nombre' => 'Bebida Cola 1.5L',
                'marca' => 'Coca Cola',
                'descripcion' => 'Bebida gaseosa',
                'activo' => true,
                'id_categoria' => $bebidas->id_categoria,
            ],
            [
                'codigo_barra' => '780000000003',
                'nombre' => 'Papas Fritas 150g',
                'marca' => 'Lays',
                'descripcion' => 'Snack salado',
                'activo' => true,
                'id_categoria' => $snacks->id_categoria,
            ],
            [
                'codigo_barra' => '780000000004',
                'nombre' => 'Arroz 1kg',
                'marca' => 'Miraflores',
                'descripcion' => 'Arroz blanco',
                'activo' => true,
                'id_categoria' => $abarrotes->id_categoria,
            ],
        ]);
    }
}
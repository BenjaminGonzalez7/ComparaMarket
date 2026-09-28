<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Precio;
use App\Models\User;
use App\Models\Producto;
use App\Models\Sucursal;

class PrecioSeeder extends Seeder
{
    public function run(): void
    {
        $usuario = User::first();

        $productos = Producto::all();
        $sucursales = Sucursal::all();

        foreach ($productos as $producto) {

            foreach ($sucursales as $sucursal) {

                Precio::create([
                    'valor' => rand(500, 5000),
                    'id_usuario' => $usuario->id_usuario,
                    'id_producto' => $producto->id_producto,
                    'id_sucursal' => $sucursal->id_sucursal,
                ]);

            }
        }
    }
}
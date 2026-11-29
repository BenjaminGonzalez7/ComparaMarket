<?php

namespace Database\Seeders;

use App\Models\Sucursal;
use App\Services\CadenasSupermercado;
use App\Services\IdentificadoresCatalogo;
use Illuminate\Database\Seeder;

class SucursalSeeder extends Seeder
{
    public static function datos(): array
    {
        return json_decode(file_get_contents(database_path('mongodb/sucursales.json')), true, flags: JSON_THROW_ON_ERROR);
    }

    public function run(IdentificadoresCatalogo $identificadores): void
    {
        foreach (self::datos() as $sucursal) {
            if (Sucursal::where('nombre', $sucursal['nombre'])->where('direccion', $sucursal['direccion'])->exists()) {
                continue;
            }

            $sucursal['cadena'] = CadenasSupermercado::documento($sucursal['_id']);
            $sucursal['_id'] = $identificadores->siguiente('sucursales');
            Sucursal::create($sucursal);
        }
    }
}

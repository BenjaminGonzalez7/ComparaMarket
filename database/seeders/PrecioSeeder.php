<?php

namespace Database\Seeders;

use App\Actions\Fortify\CreateNewUser;
use App\Models\Precio;
use App\Models\Producto;
use App\Models\Sucursal;
use App\Models\User;
use App\Services\IdentificadoresCatalogo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PrecioSeeder extends Seeder
{
    public function run(IdentificadoresCatalogo $identificadores, CreateNewUser $crearUsuario): void
    {
        $productos = collect(ProductoSeeder::datos())->keyBy('_id');
        $sucursales = collect(SucursalSeeder::datos())->keyBy('_id');
        $reportes = json_decode(file_get_contents(database_path('mongodb/precios.json')), true, flags: JSON_THROW_ON_ERROR);
        $correo = 'reportes-seed@example.test';
        $usuario = User::where('correo', $correo)->first();

        foreach ($reportes as $reporte) {
            $producto = Producto::where('codigo_barra', $productos[$reporte['producto_id']]['codigo_barra'])
                ->where('activo', true)->first();
            $sucursalDatos = $sucursales[$reporte['sucursal']['_id']];
            $sucursal = Sucursal::where('nombre', $sucursalDatos['nombre'])
                ->where('direccion', $sucursalDatos['direccion'])->where('activo', true)->first();

            if ($producto === null || $sucursal === null) {
                continue;
            }

            if ($usuario === null) {
                $password = Str::password(32);
                $usuario = $crearUsuario->create(['correo' => $correo, 'password' => $password, 'password_confirmation' => $password]);
            }

            $productoId = IdentificadoresCatalogo::original($producto);
            $sucursalId = IdentificadoresCatalogo::original($sucursal);
            $usuarioId = IdentificadoresCatalogo::original($usuario);

            if (Precio::whereRaw([
                'producto_id' => $productoId,
                'usuario_id' => $usuarioId,
                'sucursal._id' => $sucursalId,
                'valor' => $reporte['valor'],
            ])->exists()) {
                continue;
            }

            Precio::create([
                '_id' => $identificadores->siguiente('precios'),
                'producto_id' => $productoId,
                'usuario_id' => $usuarioId,
                'sucursal' => ['_id' => $sucursalId, 'nombre' => $sucursal->nombre, 'comuna' => $sucursal->comuna],
                'valor' => $reporte['valor'],
                'fecha_hora' => now('UTC'),
            ]);
        }
    }
}

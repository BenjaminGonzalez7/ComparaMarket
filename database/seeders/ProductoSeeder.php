<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Services\IdentificadoresCatalogo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use MongoDB\BSON\Int64;

class ProductoSeeder extends Seeder
{
    public static function datos(): array
    {
        return json_decode(file_get_contents(database_path('mongodb/productos.json')), true, flags: JSON_THROW_ON_ERROR);
    }

    public function run(IdentificadoresCatalogo $identificadores): void
    {
        $categorias = [];
        $mayorCategoria = 0;
        $existentes = DB::connection('mongodb')->getCollection('productos')
            ->find(['categoria' => ['$exists' => true]], ['projection' => ['categoria' => 1], 'sort' => ['_id' => 1]]);
        foreach ($existentes as $existente) {
            $categoria = $existente['categoria'];
            $id = data_get($categoria, '_id') ?? data_get($categoria, 'id');
            $nombre = data_get($categoria, 'nombre');
            if ((! is_int($id) && ! ($id instanceof Int64)) || ! is_string($nombre)) {
                continue;
            }

            $id = (int) (string) $id;
            $mayorCategoria = max($mayorCategoria, $id);
            $categorias[mb_strtolower(trim($nombre))] ??= ['_id' => $id, 'nombre' => $nombre];
        }

        foreach (self::datos() as $producto) {
            if (Producto::where('codigo_barra', $producto['codigo_barra'])->exists()) {
                continue;
            }

            $nombre = $producto['categoria']['nombre'];
            $clave = mb_strtolower(trim($nombre));
            if (! isset($categorias[$clave])) {
                $mayorCategoria = $identificadores->siguiente('categorias', $mayorCategoria);
                $categorias[$clave] = ['_id' => $mayorCategoria, 'nombre' => $nombre];
            }

            $producto['categoria'] = $categorias[$clave];
            $producto['_id'] = $identificadores->siguiente('productos');
            Producto::create($producto);
        }
    }
}

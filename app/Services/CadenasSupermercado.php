<?php

namespace App\Services;

class CadenasSupermercado
{
    public const OPCIONES = [1 => 'Líder', 2 => 'Jumbo', 3 => 'Santa Isabel'];

    public static function documento(int $id): array
    {
        return ['_id' => $id, 'nombre' => self::OPCIONES[$id]];
    }
}

<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Sucursal extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Configuración de MongoDB
    |--------------------------------------------------------------------------
    */

    protected $connection = 'mongodb';

    protected $table = 'sucursales';

    protected $primaryKey = '_id';

    protected $keyType = 'int';

    public $timestamps = false;

    public $incrementing = false;

    /*
    |--------------------------------------------------------------------------
    | Campos permitidos
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        '_id',
        'nombre',
        'direccion',
        'comuna',
        'cadena',
        'activo',
    ];

    /*
    |--------------------------------------------------------------------------
    | Conversiones de datos
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'activo' => 'boolean',
    ];
}

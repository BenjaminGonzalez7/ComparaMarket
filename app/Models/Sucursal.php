<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Sucursal extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'sucursales';

    protected $primaryKey = '_id';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        '_id',
        'nombre',
        'direccion',
        'comuna',
        'cadena',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];
}

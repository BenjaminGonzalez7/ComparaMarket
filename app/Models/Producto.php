<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Producto extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'productos';

    public $timestamps = false;

    protected $keyType = 'int';

    public $incrementing = false;

    protected $fillable = [
        '_id',
        'codigo_barra',
        'nombre',
        'marca',
        'descripcion',
        'activo',
        'categoria',
    ];

    protected $casts = [
        '_id' => 'integer',
        'activo' => 'boolean',
    ];
}
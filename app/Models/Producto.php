<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Producto extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Configuracion de MongoDB
    |--------------------------------------------------------------------------
    */

    protected $connection = 'mongodb';

    protected $table = 'productos';

    protected $primaryKey = '_id';

    public $timestamps = false;

    public $incrementing = false;

    /*
    |--------------------------------------------------------------------------
    | Identificadores
    |--------------------------------------------------------------------------
    |
    | ComparaMarket utiliza productos con identificadores
    | numericos y productos con ObjectId de MongoDB.
    |
    | No convertimos _id a entero, ya que eso puede
    | alterar los identificadores ObjectId.
    |
    */

    protected $keyType = 'string';

    /*
    |--------------------------------------------------------------------------
    | Campos permitidos
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        '_id',
        'codigo_barra',
        'nombre',
        'marca',
        'descripcion',
        'activo',
        'categoria',
        'imagen_clave',
    ];

    /*
    |--------------------------------------------------------------------------
    | Conversiones
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'activo' => 'boolean',
    ];
}

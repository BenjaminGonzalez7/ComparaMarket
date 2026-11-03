<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Precio extends Model
{
    /*
    |--------------------------------------------------------------------------
    | CONFIGURACIÓN DE MONGODB
    |--------------------------------------------------------------------------
    */

    protected $connection = 'mongodb';

    protected $table = 'precios';

    protected $primaryKey = '_id';

    public $timestamps = false;

    public $incrementing = false;

    /*
    |--------------------------------------------------------------------------
    | CAMPOS PERMITIDOS
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        '_id',
        'producto_id',
        'sucursal',
        'usuario_id',
        'valor',
        'fecha_hora',
    ];

    /*
    |--------------------------------------------------------------------------
    | CONVERSIONES DE DATOS
    |--------------------------------------------------------------------------
    |
    | No convertimos los identificadores a enteros.
    |
    | Esto permite conservar correctamente:
    |
    | - Identificadores numéricos.
    | - Identificadores ObjectId.
    | - Referencias de productos y usuarios.
    |
    */

    protected $casts = [
        'valor' => 'decimal:2',
        'fecha_hora' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | USUARIO QUE REGISTRÓ EL PRECIO
    |--------------------------------------------------------------------------
    */

    public function usuario()
    {
        return $this->belongsTo(
            User::class,
            'usuario_id',
            '_id'
        );
    }
}

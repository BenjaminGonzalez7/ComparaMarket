<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Precio extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Configuración de MongoDB
    |--------------------------------------------------------------------------
    */

    protected $connection = 'mongodb';

    protected $table = 'precios';

    protected $primaryKey = '_id';

    public $timestamps = false;

    public $incrementing = false;

    /*
    |--------------------------------------------------------------------------
    | Campos permitidos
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
    | Conversiones de datos
    |--------------------------------------------------------------------------
    |
    | No convertimos _id ni usuario_id a enteros.
    | Así conservamos los ObjectId de los registros
    | antiguos y los números de los registros nuevos.
    |
    */

    protected $casts = [
        'producto_id' => 'integer',
        'valor' => 'decimal:2',
        'fecha_hora' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Usuario que registró el precio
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

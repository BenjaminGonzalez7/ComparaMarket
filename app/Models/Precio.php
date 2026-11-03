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
    | Los identificadores principales son numéricos.
    | El subdocumento sucursal mantiene su estructura
    | y el valor conserva su tratamiento decimal.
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

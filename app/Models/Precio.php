<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Precio extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'precios';

    public $timestamps = false;

    protected $keyType = 'int';

    public $incrementing = false;

    protected $fillable = [
        '_id',
        'producto_id',
        'sucursal',
        'usuario_id',
        'valor',
        'fecha_hora',
    ];

    protected $casts = [
        '_id' => 'integer',
        'producto_id' => 'integer',
        'usuario_id' => 'integer',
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
            'id'
        );
    }
}
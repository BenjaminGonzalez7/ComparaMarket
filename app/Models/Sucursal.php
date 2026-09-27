<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sucursal extends Model
{
    /**
     * Tabla asociada al modelo.
     */
    protected $table = 'sucursal';

    /**
     * Clave primaria.
     */
    protected $primaryKey = 'id_sucursal';

    /**
     * La tabla no posee created_at ni updated_at.
     */
    public $timestamps = false;

    /**
     * Campos que pueden asignarse masivamente.
     */
    protected $fillable = [
        'nombre',
        'direccion',
        'comuna',
        'activo',
    ];

    /**
     * Conversión automática de tipos.
     */
    protected $casts = [
        'activo' => 'boolean',
    ];

    /**
     * Una sucursal puede tener muchos registros de precios.
     */
    public function precios(): HasMany
    {
        return $this->hasMany(Precio::class, 'id_sucursal', 'id_sucursal');
    }
}
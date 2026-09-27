<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    /**
     * Tabla asociada al modelo.
     */
    protected $table = 'producto';

    /**
     * Clave primaria de la tabla.
     */
    protected $primaryKey = 'id_producto';

    /**
     * La tabla producto no posee created_at ni updated_at.
     */
    public $timestamps = false;

    /**
     * Campos que pueden asignarse masivamente.
     */
    protected $fillable = [
        'codigo_barra',
        'nombre',
        'marca',
        'descripcion',
        'activo',
        'id_categoria',
    ];

    /**
     * Conversión automática de tipos.
     */
    protected $casts = [
        'activo' => 'boolean',
    ];

    /**
     * Cada producto pertenece a una categoría.
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(
            Categoria::class,
            'id_categoria',
            'id_categoria'
        );
    }

    /**
     * Un producto puede tener muchos registros históricos de precios.
     */
    public function precios(): HasMany
{
    return $this->hasMany(
        Precio::class,
        'id_producto',
        'id_producto'
    );
}
    }

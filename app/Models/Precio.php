<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Precio extends Model
{
    /**
     * Tabla asociada al modelo.
     */
    protected $table = 'precio';

    /**
     * Clave primaria.
     */
    protected $primaryKey = 'id_precio';

    /**
     * La tabla no posee created_at ni updated_at.
     */
    public $timestamps = false;

    /**
     * Campos que pueden asignarse masivamente.
     *
     * No incluimos fecha_hora porque MySQL la genera
     * automáticamente con CURRENT_TIMESTAMP.
     */
    protected $fillable = [
        'valor',
        'id_usuario',
        'id_producto',
        'id_sucursal',
    ];

    /**
     * Conversión automática de tipos.
     */
    protected $casts = [
        'valor' => 'decimal:2',
        'fecha_hora' => 'datetime',
    ];

    /**
     * Usuario que registró este precio.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }

    /**
     * Producto al que pertenece este precio.
     */
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    /**
     * Sucursal donde se registró este precio.
     */
    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Sucursal::class, 'id_sucursal', 'id_sucursal');
    }
}
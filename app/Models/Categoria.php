<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    /**
     * Tabla asociada al modelo.
     */
    protected $table = 'categoria';

    /**
     * Clave primaria.
     */
    protected $primaryKey = 'id_categoria';

    /**
     * La tabla no tiene created_at ni updated_at.
     */
    public $timestamps = false;

    /**
     * Campos que pueden asignarse masivamente.
     */
    protected $fillable = [
        'nombre',
    ];

    /**
     * Una categoría puede tener muchos productos.
     */
    public function productos(): HasMany
    {
        return $this->hasMany(
            Producto::class,
            'id_categoria',
            'id_categoria'
        );
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rol extends Model
{
    /**
     * Tabla asociada al modelo.
     */
    protected $table = 'rol';

    /**
     * Clave primaria.
     */
    protected $primaryKey = 'id_rol';

    /**
     * La tabla no posee created_at ni updated_at.
     */
    public $timestamps = false;

    /**
     * Campos que pueden asignarse masivamente.
     */
    protected $fillable = [
        'nombre',
    ];

    /**
     * Un rol puede pertenecer a muchos usuarios.
     */
    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class, 'id_rol', 'id_rol');
    }
}
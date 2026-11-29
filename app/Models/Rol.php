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

    public function getConnectionName(): ?string
    {
        return parent::getConnectionName() ?? config('database.sql_auth_connection');
    }

    /**
     * Un rol puede pertenecer a muchos usuarios SQL.
     */
    public function usuarios(): HasMany
    {
        return $this->hasMany(
            UsuarioSql::class,
            'id_rol',
            'id_rol'
        );
    }
}

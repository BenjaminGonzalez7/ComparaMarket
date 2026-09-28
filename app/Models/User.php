<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Tabla utilizada por este modelo.
     */
    protected $table = 'usuario';

    /**
     * Clave primaria de la tabla.
     */
    protected $primaryKey = 'id_usuario';

    /**
     * La tabla usuario no posee created_at ni updated_at.
     */
    public $timestamps = false;

    /**
     * Campos que pueden asignarse masivamente.
     */
    protected $fillable = [
        'correo',
        'contrasena',
        'id_rol',
    ];

    /**
     * Campos ocultos al serializar.
     */
    protected $hidden = [
        'contrasena',
    ];

    /**
     * Indica a Laravel qué columna contiene la contraseña.
     */
    public function getAuthPasswordName(): string
    {
        return 'contrasena';
    }

    /**
     * Devuelve la contraseña almacenada.
     */
    public function getAuthPassword(): string
    {
        return $this->contrasena;
    }

    /**
     * Compatibilidad con Laravel:
     * algunos componentes esperan $user->name.
     */
    public function getNameAttribute(): string
    {
        return $this->correo;
    }

    /**
     * Compatibilidad con Laravel:
     * algunos componentes esperan $user->email.
     */
    public function getEmailAttribute(): string
    {
        return $this->correo;
    }

    /**
     * Indica si el correo está verificado.
     *
     * Como tu modelo no utiliza email_verified_at,
     * se considera verificado.
     */
    public function hasVerifiedEmail(): bool
    {
        return true;
    }

    /**
     * Obtiene la inicial para representar al usuario.
     */
    public function initials(): string
    {
        return strtoupper(substr($this->correo, 0, 1));
    }

    /**
     * Un usuario puede registrar muchos precios.
     */
    public function precios(): HasMany
    {
        return $this->hasMany(
            Precio::class,
            'id_usuario',
            'id_usuario'
        );
    }

    /**
     * Un usuario pertenece a un rol.
     */
    public function rol(): BelongsTo
    {
        return $this->belongsTo(
            Rol::class,
            'id_rol',
            'id_rol'
        );
    }

    /**
     * Determina si el usuario posee el rol administrador.
     */
    public function esAdministrador(): bool
    {
        return $this->rol?->nombre === 'administrador';
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use MongoDB\Laravel\Eloquent\Model;

class User extends Model implements \Illuminate\Contracts\Auth\Authenticatable
{
    use HasFactory, Notifiable, \Illuminate\Auth\Authenticatable;

    protected $connection = 'mongodb';

    protected $table = 'usuarios';

    protected $primaryKey = '_id';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        '_id',
        'correo',
        'contrasena',
        'rol',
    ];

    protected $hidden = [
        'contrasena',
    ];

    /*
    |--------------------------------------------------------------------------
    | Conversiones
    |--------------------------------------------------------------------------
    |
    | No convertimos _id a entero, ya que existen
    | usuarios históricos con ObjectId y usuarios
    | nuevos con identificadores numéricos.
    |
    */

    protected $casts = [];

    /*
    |--------------------------------------------------------------------------
    | Autenticación
    |--------------------------------------------------------------------------
    */

    public function getAuthPasswordName(): string
    {
        return 'contrasena';
    }

    public function getAuthPassword(): string
    {
        return $this->contrasena;
    }

    /*
    |--------------------------------------------------------------------------
    | Datos del usuario
    |--------------------------------------------------------------------------
    */

    public function getNameAttribute(): string
    {
        return $this->correo;
    }

    public function getEmailAttribute(): string
    {
        return $this->correo;
    }

    public function hasVerifiedEmail(): bool
    {
        return true;
    }

    public function initials(): string
    {
        return strtoupper(substr($this->correo, 0, 1));
    }

    /*
    |--------------------------------------------------------------------------
    | Permisos de administrador
    |--------------------------------------------------------------------------
    */

    public function esAdministrador(): bool
    {
        return ($this->rol['nombre'] ?? null) === 'administrador';
    }
}

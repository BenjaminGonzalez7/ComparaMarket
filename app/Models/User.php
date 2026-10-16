<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use MongoDB\Laravel\Eloquent\Model;

class User extends Model implements \Illuminate\Contracts\Auth\Authenticatable
{
    use HasFactory, Notifiable, \Illuminate\Auth\Authenticatable;

    protected $connection = 'mongodb';

    protected $table = 'usuarios';

    public $timestamps = false;

    protected $keyType = 'int';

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

    protected $casts = [
        '_id' => 'integer',
    ];

    public function getAuthPasswordName(): string
    {
        return 'contrasena';
    }

    public function getAuthPassword(): string
    {
        return $this->contrasena;
    }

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

    public function esAdministrador(): bool
    {
        return ($this->rol['nombre'] ?? null) === 'administrador';
    }
}
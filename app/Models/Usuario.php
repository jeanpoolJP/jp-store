<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Para autenticación
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable; // Traits comunes en modelos de usuario

    // Nombre de la tabla (opcional si coincide con el plural del modelo)
    protected $table = 'usuarios';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'nombre',
        'email',
        'password',
        'rol_id',
        'activo',
    ];

    // Campos que deben ocultarse al serializar (por seguridad)
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relación: un usuario pertenece a un rol
    public function rol()
    {
        return $this->belongsTo(Role::class, 'rol_id');
    }

    // Si quieres agregar mutadores, por ejemplo, para encriptar la contraseña automáticamente
    public function setPasswordAttribute($value)
    {
        // Encripta la contraseña antes de guardarla
        $this->attributes['password'] = bcrypt($value);
    }
}

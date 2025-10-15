<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    // Nombre de la tabla asociada
    protected $table = 'roles';

    // Campos que se pueden asignar de forma masiva

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    // Relaciones: Un rol puede tener muchos usuarios
    public function usuarios()
    {
        return $this->hasMany(User::class, 'rol_id');
    }
}

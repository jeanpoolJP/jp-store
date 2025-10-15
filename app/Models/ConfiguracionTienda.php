<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfiguracionTienda extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'configuracion_tienda';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'nombre_tienda',
        'ruc',
        'direccion',
        'telefono',
        'correo',
        'logo',
    ];

    // Método opcional para obtener la URL del logo
    public function getLogoUrlAttribute()
    {
        // Retorna la URL completa del logo si existe, sino null
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    // Método para mostrar información básica de la tienda
    public function infoBasica()
    {
        return [
            'nombre' => $this->nombre_tienda,
            'ruc' => $this->ruc,
            'direccion' => $this->direccion,
            'telefono' => $this->telefono,
            'correo' => $this->correo,
        ];
    }
}

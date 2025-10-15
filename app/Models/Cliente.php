<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    // Nombre de la tabla (opcional si coincide con el plural del modelo)
    protected $table = 'clientes';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'nombre',
        'dni',
        'direccion',
        'telefono',
        'correo',
    ];

    // Relación: un cliente puede tener muchas ventas
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'cliente_id');
    }

    // Accessor para mostrar el nombre en mayúsculas
    public function getNombreMayusAttribute()
    {
        // Devuelve el nombre en mayúsculas
        return strtoupper($this->nombre);
    }

    // Método para obtener un identificador legible (por ejemplo en facturas)
    public function getIdentificadorAttribute()
    {
        // Usa el DNI si existe, sino muestra 'SIN DNI'
        return $this->dni ?? 'SIN DNI';
    }
}

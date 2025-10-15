<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MetodoPago extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'metodos_pago';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    // Relación: un método de pago puede estar en muchas ventas
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'metodo_pago_id');
    }
}

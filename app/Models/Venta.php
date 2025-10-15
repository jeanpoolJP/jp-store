<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'ventas';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'usuario_id',
        'cliente_id',
        'metodo_pago_id',
        'fecha_venta',
        'subtotal',
        'igv',
        'total',
        'comprobante',
        'numero_comprobante',
        'estado',
    ];

    // Relación: una venta pertenece a un usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    // Relación: una venta pertenece a un cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    // Relación: una venta tiene un método de pago
    public function metodoPago()
    {
        return $this->belongsTo(MetodoPago::class, 'metodo_pago_id');
    }

    // Relación: una venta puede tener muchos detalles
    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'venta_id');
    }

    // Accessor para calcular el IGV automáticamente
    public function getIgvAttribute($value)
    {
        return $value ?? $this->subtotal * 0.18;
    }

    // Accessor para calcular el total automáticamente
    public function getTotalAttribute($value)
    {
        return $value ?? $this->subtotal + $this->igv;
    }
}

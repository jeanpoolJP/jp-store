<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'detalle_ventas';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'venta_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
    ];

    // Relación: cada detalle pertenece a una venta
    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }

    // Relación: cada detalle pertenece a un producto
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    // Mutador para calcular subtotal automáticamente al asignar cantidad y precio
    public function setCantidadAttribute($value)
    {
        $this->attributes['cantidad'] = $value;

        if (isset($this->attributes['precio_unitario'])) {
            $this->attributes['subtotal'] = $value * $this->attributes['precio_unitario'];
        }
    }

    public function setPrecioUnitarioAttribute($value)
    {
        $this->attributes['precio_unitario'] = $value;

        if (isset($this->attributes['cantidad'])) {
            $this->attributes['subtotal'] = $value * $this->attributes['cantidad'];
        }
    }

    // Método para actualizar stock del producto al guardar el detalle
    public function reducirStockProducto()
    {
        $producto = $this->producto;
        if ($producto) {
            $producto->stock -= $this->cantidad;
            $producto->save();
        }
    }
}

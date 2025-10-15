<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    // Nombre de la tabla (opcional si el plural coincide)
    protected $table = 'productos';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'categoria_id',
        'codigo',
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'estado',
    ];

    // Relación: un producto pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    // Relación: un producto puede tener muchos detalles de venta
    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'producto_id');
    }

    // Accessor opcional para mostrar precio con formato
    public function getPrecioFormateadoAttribute()
    {
        // Devuelve el precio en formato 0,000.00
        return number_format($this->precio, 2);
    }

    // Método para reducir stock al realizar una venta
    public function reducirStock($cantidad)
    {
        // Disminuye el stock y guarda los cambios
        $this->stock -= $cantidad;
        $this->save();
    }
}

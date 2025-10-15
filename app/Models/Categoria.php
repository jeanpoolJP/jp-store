<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory; // Permite usar factories para generar datos de prueba

    // Nombre de la tabla (opcional si sigue la convención plural del modelo)
    protected $table = 'categorias';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
    ];

    // Si quieres definir relaciones, por ejemplo con productos
    public function productos()
    {
        return $this->hasMany(Producto::class, 'categoria_id');
    }
}

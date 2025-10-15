<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReporteVenta extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'reportes_ventas';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'usuario_id',
        'tipo_reporte',
        'fecha_generacion',
        'ruta_archivo',
    ];

    // Relación: un reporte pertenece a un usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    // Accessor para obtener la ruta completa del archivo
    public function getArchivoUrlAttribute()
    {
        // Retorna la URL completa del archivo si existe, sino null
        return $this->ruta_archivo ? asset('storage/' . $this->ruta_archivo) : null;
    }

    // Método opcional para formatear tipo de reporte en minúsculas o legible
    public function getTipoReporteFormateadoAttribute()
    {
        return ucfirst(strtolower($this->tipo_reporte));
    }
}

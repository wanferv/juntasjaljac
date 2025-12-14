<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoIdentificacion extends Model
{
    use HasFactory;

    protected $table = 'gen_tipos_identificacion';

    // Según el SQL solo existen id, nombre, timestamps
    protected $fillable = [ 'nombre' ];

    // No hay campo estado en el dump provisto
    protected $casts = [];

    // Relación con ciudadanos
    public function ciudadanos()
    {
        return $this->hasMany(Ciudadano::class, 'tipo_identificacion_id');
    }

    // Scope para activos
    public function scopeOrdenNombre($query)
    {
        return $query->orderBy('nombre');
    }
}
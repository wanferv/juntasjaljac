<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudEstado extends Model
{
    use HasFactory;

    protected $table = 'gup_sc_estados';

    protected $fillable = [
        'nombre',
        'descripcion',
        'color',
        'es_final',
        'orden',
        'activo'
    ];

    protected $casts = [
        'es_final' => 'boolean',
        'activo' => 'boolean',
        'orden' => 'integer'
    ];

    // Relaciones
    public function solicitudes()
    {
        return $this->hasMany(SolicitudComunitaria::class, 'estado_id');
    }

    public function seguimientosNuevo()
    {
        return $this->hasMany(SolicitudSeguimiento::class, 'estado_nuevo_id');
    }

    public function seguimientosAnterior()
    {
        return $this->hasMany(SolicitudSeguimiento::class, 'estado_anterior_id');
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('activo', true)->orderBy('orden');
    }
}

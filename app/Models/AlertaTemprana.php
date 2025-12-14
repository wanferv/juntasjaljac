<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

/**
 * Modelo para Alertas Tempranas
 * Sistema de monitoreo de condiciones de vida
 */
class AlertaTemprana extends Model
{
    use HasFactory, Auditable;

    protected $table = 'gup_alertas_tempranas';

    protected $fillable = [
        'tipo_alerta',
        'descripcion',
        'nivel_prioridad',
        'estado',
        'datos_adicionales',
        'fecha_deteccion',
        'fecha_resolucion',
        'acciones_tomadas',
        'id_ciudad',
        'id_comunidad',
        'usuario_reporta_id',
        'usuario_resuelve_id',
    ];

    protected $casts = [
        'fecha_deteccion' => 'datetime',
        'fecha_resolucion' => 'datetime',
        'datos_adicionales' => 'array',
    ];

    /**
     * Relación con ciudad
     */
    public function ciudad()
    {
        return $this->belongsTo(\App\Models\Ciudad::class, 'id_ciudad');
    }

    /**
     * Relación con comunidad
     */
    public function comunidad()
    {
        return $this->belongsTo(Comunidad::class, 'id_comunidad');
    }

    /**
     * Usuario que reporta
     */
    public function usuarioReporta()
    {
        return $this->belongsTo(\App\Models\User::class, 'usuario_reporta_id');
    }

    /**
     * Usuario que resuelve
     */
    public function usuarioResuelve()
    {
        return $this->belongsTo(\App\Models\User::class, 'usuario_resuelve_id');
    }

    /**
     * Scopes
     */
    public function scopeActivas($query)
    {
        return $query->where('estado', 'activa');
    }

    public function scopePrioridadAlta($query)
    {
        return $query->where('nivel_prioridad', 'alta');
    }

    public function scopePrioridadMedia($query)
    {
        return $query->where('nivel_prioridad', 'media');
    }

    public function scopePrioridadBaja($query)
    {
        return $query->where('nivel_prioridad', 'baja');
    }

    /**
     * Obtener badge HTML según prioridad
     */
    public function getBadgePrioridadAttribute(): string
    {
        $badges = [
            'alta' => '<span class="badge bg-danger">Alta</span>',
            'media' => '<span class="badge bg-warning">Media</span>',
            'baja' => '<span class="badge bg-info">Baja</span>',
        ];

        return $badges[$this->nivel_prioridad] ?? '<span class="badge bg-secondary">No definido</span>';
    }

    /**
     * Obtener badge HTML según estado
     */
    public function getBadgeEstadoAttribute(): string
    {
        $badges = [
            'activa' => '<span class="badge bg-danger">Activa</span>',
            'en_proceso' => '<span class="badge bg-warning">En Proceso</span>',
            'resuelta' => '<span class="badge bg-success">Resuelta</span>',
            'descartada' => '<span class="badge bg-secondary">Descartada</span>',
        ];

        return $badges[$this->estado] ?? '<span class="badge bg-secondary">No definido</span>';
    }
}

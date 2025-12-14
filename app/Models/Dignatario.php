<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use App\Traits\Auditable;

class Dignatario extends Model
{
    use SoftDeletes, Auditable;
    
    protected $table = 'gup_dignatarios';
    
    protected $fillable = [
        'id_junta',
        'id_ciudadano',
        'id_cargo',
        'id_periodo',
        'id_comision',
        'fecha_posesion',
        'fecha_retiro',
        'motivo_retiro',
        'estado',
        'documento_nombramiento',
        'observaciones',
        'created_by',
        'updated_by'
    ];
    
    protected $casts = [
        'fecha_posesion' => 'date',
        'fecha_retiro' => 'date'
    ];
    
    /**
     * Relación con junta
     */
    public function junta()
    {
        return $this->belongsTo(Junta::class, 'id_junta');
    }
    
    /**
     * Relación con ciudadano
     */
    public function ciudadano()
    {
        return $this->belongsTo(Ciudadano::class, 'id_ciudadano');
    }
    
    /**
     * Relación con cargo
     */
    public function cargo()
    {
        return $this->belongsTo(Cargo::class, 'id_cargo');
    }
    
    /**
     * Relación con periodo
     */
    public function periodo()
    {
        return $this->belongsTo(Periodo::class, 'id_periodo');
    }
    
    /**
     * Relación con comisión
     */
    public function comision()
    {
        return $this->belongsTo(Comision::class, 'id_comision');
    }
    
    /**
     * Relación con usuario que creó
     */
    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    /**
     * Scope para dignatarios activos
     */
    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo')
                     ->whereNull('fecha_retiro');
    }
    
    /**
     * Scope para dignatarios de una junta específica
     */
    public function scopeDeJunta($query, $idJunta)
    {
        return $query->where('id_junta', $idJunta);
    }
    
    /**
     * Scope para dignatarios del periodo actual
     */
    public function scopePeriodoActual($query)
    {
        return $query->whereHas('periodo', function($q) {
            $q->activo();
        });
    }
    
    /**
     * Scope para dignatarios vigentes (activos + periodo vigente)
     */
    public function scopeVigentes($query)
    {
        return $query->activos()->periodoActual();
    }
    
    /**
     * Verificar si el dignatario está vigente
     */
    public function getEstaVigenteAttribute()
    {
        return $this->estado === 'activo' 
               && is_null($this->fecha_retiro)
               && $this->periodo->esta_vigente;
    }
    
    /**
     * Obtener nombre completo del ciudadano
     */
    public function getNombreCompletoAttribute()
    {
        if (!$this->ciudadano) return 'N/A';
        
        return trim(
            ($this->ciudadano->{'1er_nombre'} ?? '') . ' ' .
            ($this->ciudadano->{'2do_nombre'} ?? '') . ' ' .
            ($this->ciudadano->{'1er_apellido'} ?? '') . ' ' .
            ($this->ciudadano->{'2do_apellido'} ?? '')
        );
    }
    
    /**
     * Obtener tiempo en el cargo
     */
    public function getTiempoEnCargoAttribute()
    {
        $inicio = $this->fecha_posesion;
        $fin = $this->fecha_retiro ?? Carbon::now();
        
        return $inicio->diffForHumans($fin, true);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Traits\Auditable;

class Periodo extends Model
{
    use Auditable;
    
    protected $table = 'gup_periodos';
    
    protected $fillable = [
        'nombre',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'descripcion'
    ];
    
    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date'
    ];
    
    /**
     * Relación con dignatarios
     */
    public function dignatarios()
    {
        return $this->hasMany(Dignatario::class, 'id_periodo');
    }
    
    /**
     * Scope para periodo activo
     */
    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }
    
    /**
     * Scope para periodos vigentes (por fecha)
     */
    public function scopeVigente($query)
    {
        $hoy = Carbon::now()->toDateString();
        return $query->where('fecha_inicio', '<=', $hoy)
                     ->where('fecha_fin', '>=', $hoy);
    }
    
    /**
     * Verificar si el periodo está vigente por fechas
     */
    public function getEstaVigenteAttribute()
    {
        $hoy = Carbon::now();
        return $this->fecha_inicio <= $hoy && $this->fecha_fin >= $hoy;
    }
    
    /**
     * Obtener duración en años
     */
    public function getDuracionAniosAttribute()
    {
        return $this->fecha_inicio->diffInYears($this->fecha_fin);
    }
}

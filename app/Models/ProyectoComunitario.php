<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class ProyectoComunitario extends Model
{
    use SoftDeletes, Auditable;

    protected $table = 'gup_proyectos';

    protected $fillable = [
        'id_junta',
        'id_comunidad',
        'titulo',
        'descripcion',
        'objetivo',
        'ubicacion',
        'presupuesto_estimado',
        'presupuesto_ejecutado',
        'fecha_inicio',
        'fecha_fin_estimada',
        'fecha_fin_real',
        'porcentaje_avance',
        'estado',
        'prioridad',
        'beneficiarios_estimados',
        'responsable_nombre',
        'responsable_contacto',
        'visible_publico',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'presupuesto_estimado' => 'decimal:2',
        'presupuesto_ejecutado' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_fin_estimada' => 'date',
        'fecha_fin_real' => 'date',
        'visible_publico' => 'boolean',
        'porcentaje_avance' => 'integer',
        'beneficiarios_estimados' => 'integer'
    ];

    // Relaciones
    public function junta()
    {
        return $this->belongsTo(Junta::class, 'id_junta');
    }

    public function evaluacionIa()
    {
        return $this->hasOne(EvaluacionIa::class, 'id_proyecto');
    }

    public function comunidad()
    {
        return $this->belongsTo(Comunidad::class, 'id_comunidad');
    }

    public function hitos()
    {
        return $this->hasMany(ProyectoHito::class, 'id_proyecto')->orderBy('orden');
    }

    public function documentos()
    {
        return $this->hasMany(ProyectoDocumento::class, 'id_proyecto');
    }

    public function comentarios()
    {
        return $this->hasMany(ProyectoComentario::class, 'id_proyecto')
            ->whereNull('id_comentario_padre')
            ->where('aprobado', true)
            ->latest();
    }

    public function calificaciones()
    {
        return $this->hasMany(ProyectoCalificacion::class, 'id_proyecto');
    }

    public function seguimiento()
    {
        return $this->hasMany(ProyectoSeguimiento::class, 'id_proyecto')->latest();
    }

    public function categorias()
    {
        return $this->belongsToMany(
            ProyectoCategoria::class,
            'gup_proyectos_categorias_pivot',
            'id_proyecto',
            'id_categoria'
        );
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function actualizador()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Accessors
    public function getCalificacionPromedioAttribute()
    {
        return round($this->calificaciones()->avg('calificacion') ?? 0, 1);
    }

    public function getTotalComentariosAttribute()
    {
        return $this->comentarios()->count();
    }

    public function getTotalCalificacionesAttribute()
    {
        return $this->calificaciones()->count();
    }

    public function getPresupuestoEjecutadoPorcentajeAttribute()
    {
        if (!$this->presupuesto_estimado || $this->presupuesto_estimado == 0) {
            return 0;
        }
        return round(($this->presupuesto_ejecutado / $this->presupuesto_estimado) * 100, 2);
    }

    public function getEstadoColorAttribute()
    {
        return match($this->estado) {
            'planificacion' => 'secondary',
            'aprobado' => 'info',
            'en_ejecucion' => 'success',
            'pausado' => 'warning',
            'completado' => 'primary',
            'cancelado' => 'danger',
            default => 'secondary'
        };
    }

    // Scopes
    public function scopePublicos($query)
    {
        return $query->where('visible_publico', true);
    }

    public function scopeActivos($query)
    {
        return $query->whereIn('estado', ['aprobado', 'en_ejecucion']);
    }

    public function scopePorJunta($query, $juntaId)
    {
        return $query->where('id_junta', $juntaId);
    }

    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    public function scopeBuscar($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('titulo', 'like', '%' . $search . '%')
              ->orWhere('descripcion', 'like', '%' . $search . '%')
              ->orWhere('objetivo', 'like', '%' . $search . '%');
        });
    }
}

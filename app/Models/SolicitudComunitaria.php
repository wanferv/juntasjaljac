<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class SolicitudComunitaria extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $table = 'gup_sc_solicitudes';

    protected $fillable = [
        'numero_solicitud',
        'junta_id',
        'ciudadano_id',
        'categoria_id',
        'estado_id',
        'asunto',
        'descripcion',
        'ubicacion',
        'latitud',
        'longitud',
        'adjuntos',
        'prioridad',
        'asignado_a',
        'fecha_asignacion',
        'fecha_cierre',
        'observaciones_cierre',
        'calificacion',
        'comentario_calificacion',
        'fecha_calificacion'
    ];

    protected $casts = [
        'adjuntos' => 'array',
        'latitud' => 'decimal:7',
        'longitud' => 'decimal:7',
        'fecha_asignacion' => 'datetime',
        'fecha_cierre' => 'datetime',
        'fecha_calificacion' => 'datetime',
        'calificacion' => 'integer'
    ];

    protected $appends = ['dias_transcurridos', 'estado_color', 'prioridad_badge'];

    // Relaciones
    public function junta()
    {
        return $this->belongsTo(\App\Models\Junta::class, 'junta_id');
    }

    public function ciudadano()
    {
        return $this->belongsTo(Ciudadano::class, 'ciudadano_id');
    }

    public function categoria()
    {
        return $this->belongsTo(SolicitudCategoria::class, 'categoria_id');
    }

    public function estado()
    {
        return $this->belongsTo(SolicitudEstado::class, 'estado_id');
    }

    public function asignado()
    {
        return $this->belongsTo(User::class, 'asignado_a');
    }

    public function seguimientos()
    {
        return $this->hasMany(SolicitudSeguimiento::class, 'solicitud_id')->orderBy('created_at', 'desc');
    }

    public function notificaciones()
    {
        return $this->hasMany(SolicitudNotificacion::class, 'solicitud_id');
    }

    // Accessors
    public function getDiasTranscurridosAttribute()
    {
        return $this->created_at ? $this->created_at->diffInDays(now()) : 0;
    }

    public function getEstadoColorAttribute()
    {
        return $this->estado ? ($this->estado->color ?? '#6c757d') : '#6c757d';
    }

    public function getPrioridadBadgeAttribute()
    {
        $badges = [
            'baja' => 'bg-secondary',
            'media' => 'bg-info',
            'alta' => 'bg-warning',
            'urgente' => 'bg-danger'
        ];
        return $badges[$this->prioridad] ?? 'bg-secondary';
    }

    // Scopes
    public function scopeActivas($query)
    {
        return $query->whereHas('estado', function($q) {
            $q->where('es_final', false);
        });
    }

    public function scopePorCiudadano($query, $ciudadanoId)
    {
        return $query->where('ciudadano_id', $ciudadanoId);
    }

    public function scopePorEstado($query, $estadoId)
    {
        return $query->where('estado_id', $estadoId);
    }

    public function scopePorCategoria($query, $categoriaId)
    {
        return $query->where('categoria_id', $categoriaId);
    }

    public function scopeAsignadasA($query, $usuarioId)
    {
        return $query->where('asignado_a', $usuarioId);
    }

    // Métodos helper
    public static function generarNumeroSolicitud()
    {
        $year = date('Y');
        $ultimo = self::whereYear('created_at', $year)->count() + 1;
        return 'SC-' . $year . '-' . str_pad($ultimo, 6, '0', STR_PAD_LEFT);
    }

    public function cambiarEstado($nuevoEstadoId, $usuarioId, $comentario = null, $adjuntos = null)
    {
        $estadoAnterior = $this->estado_id;
        
        $this->update(['estado_id' => $nuevoEstadoId]);

        // Crear seguimiento
        SolicitudSeguimiento::create([
            'solicitud_id' => $this->id,
            'usuario_id' => $usuarioId,
            'estado_anterior_id' => $estadoAnterior,
            'estado_nuevo_id' => $nuevoEstadoId,
            'comentario' => $comentario,
            'adjuntos' => $adjuntos
        ]);

        // Crear notificación
        $nuevoEstado = SolicitudEstado::find($nuevoEstadoId);
        SolicitudNotificacion::create([
            'solicitud_id' => $this->id,
            'ciudadano_id' => $this->ciudadano_id,
            'tipo' => 'cambio_estado',
            'titulo' => 'Cambio de estado en su solicitud',
            'mensaje' => "Su solicitud #{$this->numero_solicitud} ha cambiado a estado: {$nuevoEstado->nombre}"
        ]);

        return true;
    }
}

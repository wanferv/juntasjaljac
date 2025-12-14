<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Asignacion extends Model
{
    use SoftDeletes, Auditable;

    protected $table = 'gup_o_asignaciones';

    protected $fillable = [
        'id_oferta',
        'id_postulacion',
        'id_ciudadano',
        'id_comunidad',
        'id_estado_asignacion',
        'fecha_asignacion',
        'fecha_inicio_entrega',
        'fecha_fin_entrega',
        'monto_asignado',
        'cantidad_beneficio',
        'unidad_medida',
        'observaciones',
        'condiciones',
        'documentos',
        'asignado_por',
        'fecha_aprobacion',
        'aprobado_por',
    ];

    protected $casts = [
        'fecha_asignacion' => 'date',
        'fecha_inicio_entrega' => 'date',
        'fecha_fin_entrega' => 'date',
        'fecha_aprobacion' => 'datetime',
        'monto_asignado' => 'decimal:2',
        'cantidad_beneficio' => 'integer',
        'documentos' => 'array',
    ];

    /**
     * Relación con oferta
     */
    public function oferta(): BelongsTo
    {
        return $this->belongsTo(Oferta::class, 'id_oferta');
    }

    /**
     * Relación con postulación
     */
    public function postulacion(): BelongsTo
    {
        return $this->belongsTo(PostulacionOferta::class, 'id_postulacion');
    }

    /**
     * Relación con ciudadano
     */
    public function ciudadano(): BelongsTo
    {
        return $this->belongsTo(Ciudadano::class, 'id_ciudadano');
    }

    /**
     * Relación con comunidad
     */
    public function comunidad(): BelongsTo
    {
        return $this->belongsTo(Comunidad::class, 'id_comunidad');
    }

    /**
     * Relación con estado de asignación
     */
    public function estadoAsignacion(): BelongsTo
    {
        return $this->belongsTo(EstadoAsignacion::class, 'id_estado_asignacion');
    }

    /**
     * Relación con usuario que asignó
     */
    public function asignadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'asignado_por');
    }

    /**
     * Relación con usuario que aprobó
     */
    public function aprobadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'aprobado_por');
    }

    /**
     * Relación con seguimientos
     */
    public function seguimientos(): HasMany
    {
        return $this->hasMany(SeguimientoAsignacion::class, 'id_asignacion');
    }

    /**
     * Accessor: Obtener nombre del beneficiario
     */
    public function getBeneficiarioNombreAttribute(): string
    {
        if ($this->ciudadano) {
            return trim(($this->ciudadano['1er_nombre'] ?? '') . ' ' . ($this->ciudadano['1er_apellido'] ?? ''));
        }
        if ($this->comunidad) {
            return $this->comunidad->name ?? 'Sin nombre';
        }
        return 'N/A';
    }

    /**
     * Accessor: Obtener identificación del beneficiario
     */
    public function getBeneficiarioIdentificacionAttribute(): string
    {
        if ($this->ciudadano) {
            return $this->ciudadano->numero_identificacion ?? 'N/A';
        }
        if ($this->comunidad) {
            return $this->comunidad->nit_identificacion ?? 'N/A';
        }
        return 'N/A';
    }

    /**
     * Accessor: Obtener tipo de beneficiario
     */
    public function getTipoBeneficiarioAttribute(): string
    {
        if ($this->id_ciudadano) {
            return 'Ciudadano';
        }
        if ($this->id_comunidad) {
            return 'Comunidad';
        }
        return 'N/A';
    }

    /**
     * Accessor: Calcular días transcurridos desde asignación
     */
    public function getDiasTranscurridosAttribute(): int
    {
        return now()->diffInDays($this->fecha_asignacion);
    }

    /**
     * Accessor: Verificar si está vencida (si hay fecha_fin_entrega)
     */
    public function getEstaVencidaAttribute(): bool
    {
        if (!$this->fecha_fin_entrega) {
            return false;
        }
        return now()->gt($this->fecha_fin_entrega) && $this->id_estado_asignacion != 4; // 4 = Entregada
    }
}

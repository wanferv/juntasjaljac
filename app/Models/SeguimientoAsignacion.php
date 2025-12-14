<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeguimientoAsignacion extends Model
{
    protected $table = 'gup_o_seguimientos_asignacion';

    protected $fillable = [
        'id_asignacion',
        'fecha_seguimiento',
        'tipo_seguimiento',
        'descripcion',
        'observaciones',
        'porcentaje_avance',
        'estado_encontrado',
        'archivos_adjuntos',
        'ubicacion_gps',
        'id_usuario',
    ];

    protected $casts = [
        'fecha_seguimiento' => 'date',
        'porcentaje_avance' => 'decimal:2',
        'archivos_adjuntos' => 'array',
    ];

    /**
     * Relación con asignación
     */
    public function asignacion(): BelongsTo
    {
        return $this->belongsTo(Asignacion::class, 'id_asignacion');
    }

    /**
     * Relación con usuario que realizó el seguimiento
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    /**
     * Accessor para obtener la URL del primer archivo adjunto
     */
    public function getArchivoEvidenciaUrlAttribute(): ?string
    {
        if (!empty($this->archivos_adjuntos) && is_array($this->archivos_adjuntos)) {
            return asset('storage/' . $this->archivos_adjuntos[0]);
        }
        return null;
    }

    /**
     * Accessor para verificar si tiene archivos adjuntos
     */
    public function getArchivoEvidenciaAttribute(): bool
    {
        return !empty($this->archivos_adjuntos);
    }
}

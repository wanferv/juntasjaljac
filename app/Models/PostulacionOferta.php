<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\Auditable;

class PostulacionOferta extends Model
{
    use Auditable;

    protected $table = 'gup_o_postulacion_ofertas'; // Nombre real de la tabla en BD

    protected $fillable = [
        'id_oferta',
        'id_tipo_postulante',
        'id_ciudadano',
        'id_comunidad',
        'fecha_postulacion',
        'id_estado',
        'observaciones'
    ];

    protected $casts = [
        'fecha_postulacion' => 'datetime'
    ];

    /**
     * Relación con la oferta
     */
    public function oferta(): BelongsTo
    {
        return $this->belongsTo(Oferta::class, 'id_oferta');
    }

    /**
     * Relación con tipo de postulante
     */
    public function tipoPostulante(): BelongsTo
    {
        return $this->belongsTo(TipoPostulante::class, 'id_tipo_postulante');
    }

    /**
     * Relación con ciudadano (opcional)
     */
    public function ciudadano(): BelongsTo
    {
        return $this->belongsTo(Ciudadano::class, 'id_ciudadano');
    }

    /**
     * Relación con comunidad (opcional)
     */
    public function comunidad(): BelongsTo
    {
        return $this->belongsTo(Comunidad::class, 'id_comunidad');
    }

    /**
     * Relación con estado de postulación
     */
    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoPostulacion::class, 'id_estado');
    }

    /**
     * Relación con los requerimientos adjuntos a esta postulación
     */
    public function requerimientos()
    {
        return $this->hasMany(PostulacionRequerimiento::class, 'id_postulacion', 'id');
    }

    /**
     * Accessor para obtener el nombre del postulante
     */
    public function getNombrePostulanteAttribute(): string
    {
        if ($this->id_tipo_postulante == 1 && $this->ciudadano) {
            return $this->ciudadano->nombre_completo;
        } elseif ($this->id_tipo_postulante == 2 && $this->comunidad) {
            return $this->comunidad->nombre;
        }
        return 'Sin asignar';
    }

    /**
     * Accessor para obtener el tipo de postulante
     */
    public function getTipoPostulanteTextAttribute(): string
    {
        return $this->tipoPostulante->name ?? 'No definido';
    }

    /**
     * Boot del modelo para disparar eventos
     */
    protected static function boot()
    {
        parent::boot();

        static::created(function ($postulacion) {
            event(new \App\Events\PostulacionCreated($postulacion));
        });
    }
}
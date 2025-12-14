<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class PostulacionRequerimiento extends Model
{
    use Auditable;

    protected $table = 'gup_o_postulacion_requerimientos';

    // Habilitar timestamps automáticos de Laravel
    public $timestamps = true;

    protected $fillable = [
        'id_postulacion',
        'id_requerimiento',
        'cumple',
        'archivo_adjunto',
        'observaciones',
        'verificado_por',
        'fecha_verificacion',
        'motivo_rechazo'
    ];

    protected $casts = [
        // NO castear 'cumple' a boolean para mantener NULL, 0, 1 tal cual
        'fecha_verificacion' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function postulacion()
    {
        return $this->belongsTo(PostulacionOferta::class, 'id_postulacion');
    }

    /**
     * Relación con OfertaRequerimiento (pivot table)
     * id_requerimiento apunta a gup_o_oferta_requerimientos.id
     */
    public function ofertaRequerimiento()
    {
        return $this->belongsTo(OfertaRequerimiento::class, 'id_requerimiento', 'id');
    }

    /**
     * Accessor para obtener el tipo de requerimiento a través de ofertaRequerimiento
     * Esto permite acceder a $postulacionRequerimiento->tipo_requerimiento
     */
    public function getTipoRequerimientoAttribute()
    {
        return $this->ofertaRequerimiento?->tipoRequerimiento;
    }

    /**
     * Relación con User (verificado_por)
     */
    public function verificadoPor()
    {
        return $this->belongsTo(User::class, 'verificado_por');
    }
}

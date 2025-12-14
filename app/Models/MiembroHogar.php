<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MiembroHogar extends Model
{
    protected $table = 'gup_h_miembros_hogar';
    
    protected $fillable = [
        'id_ciudadano',
        'id_hogar',
        'id_tipo_miembro'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relación con el ciudadano
     */
    public function ciudadano(): BelongsTo
    {
        return $this->belongsTo(Ciudadano::class, 'id_ciudadano');
    }

    /**
     * Relación con el hogar
     */
    public function hogar(): BelongsTo
    {
        return $this->belongsTo(Hogar::class, 'id_hogar');
    }

    /**
     * Relación con el tipo de miembro
     */
    public function tipoMiembro(): BelongsTo
    {
        return $this->belongsTo(TipoMiembro::class, 'id_tipo_miembro');
    }
}
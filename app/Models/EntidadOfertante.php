<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\Auditable;

class EntidadOfertante extends Model
{
    use Auditable;

    protected $table = 'gup_o_entidades_ofertantes';

    protected $fillable = [
        'name',
        'id_tipo_entidad',
        'contacto',
        'telefono',
        'email',
        'direccion'
    ];

    public $timestamps = true;
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    /**
     * Relación con tipo de entidad
     */
    public function tipoEntidad(): BelongsTo
    {
        return $this->belongsTo(TipoEntidadOfertante::class, 'id_tipo_entidad');
    }

    /**
     * Relación muchos a muchos con ofertas
     */
    public function ofertas(): BelongsToMany
    {
        return $this->belongsToMany(
            Oferta::class,
            'gup_o_entidades_ofertas',
            'id_entidad',
            'id_oferta'
        );
    }

    /**
     * Accessor para nombre completo con tipo
     */
    public function getNombreCompletoAttribute(): string
    {
        return $this->name . ' (' . $this->tipoEntidad->tipo . ')';
    }
}
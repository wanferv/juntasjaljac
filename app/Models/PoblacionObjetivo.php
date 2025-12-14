<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PoblacionObjetivo extends Model
{
    use Auditable;
    
    protected $table = 'gup_o_poblacion_objetivo';

    protected $fillable = [
        'name',
        'descripcion'
    ];

    public $timestamps = false;

    /**
     * Relación muchos a muchos con ofertas
     */
    public function ofertas(): BelongsToMany
    {
        return $this->belongsToMany(
            Oferta::class,
            'gup_o_oferta_poblacion',
            'id_poblacion',
            'id_oferta'
        );
    }
}
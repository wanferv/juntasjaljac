<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\Auditable;

class CategoriaOferta extends Model
{
    use Auditable;

    protected $table = 'gup_o_categorias_ofertas';

    protected $fillable = [
        'name',
        'descripcion'
    ];

    public $timestamps = false;

    protected $casts = [
        'id' => 'integer'
    ];

    /**
     * Relación muchos a muchos con ofertas
     */
    public function ofertas(): BelongsToMany
    {
        return $this->belongsToMany(
            Oferta::class,
            'gup_o_oferta_categoria', // Nombre correcto de la tabla pivot
            'id_categoria',
            'id_oferta'
        );
    }
}
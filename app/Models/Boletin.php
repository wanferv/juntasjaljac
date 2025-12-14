<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Boletin extends Model
{
    protected $table = 'gup_vot_boletines';

    protected $fillable = [
        'votacion_id',
        'numero_boletin',
        'titulo',
        'archivo_pdf',
        'datos_votacion',
        'resultados',
        'total_votos',
        'hash_blockchain',
        'fecha_emision'
    ];

    protected $casts = [
        'datos_votacion' => 'array',
        'resultados' => 'array',
        'fecha_emision' => 'datetime'
    ];

    /**
     * Relación con Votación
     */
    public function votacion(): BelongsTo
    {
        return $this->belongsTo(Votacion::class, 'votacion_id');
    }

    /**
     * Obtener el siguiente número de boletín para una votación
     */
    public static function getNextNumeroForVotacion($votacionId): int
    {
        $ultimo = self::where('votacion_id', $votacionId)
            ->orderBy('numero_boletin', 'desc')
            ->first();
        
        return $ultimo ? $ultimo->numero_boletin + 1 : 1;
    }

    /**
     * Obtener la URL del PDF
     */
    public function getPdfUrlAttribute(): string
    {
        return asset('storage/' . $this->archivo_pdf);
    }
}

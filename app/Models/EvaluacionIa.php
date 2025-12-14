<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluacionIa extends Model
{
    protected $table = 'gup_evaluaciones_ia';

    protected $fillable = [
        'id_proyecto',
        'puntaje_viabilidad',
        'analisis_viabilidad',
        'impacto_social',
        'analisis_financiero',
        'recomendacion',
        'tokens_usados'
    ];

    public function proyecto()
    {
        return $this->belongsTo(ProyectoComunitario::class, 'id_proyecto');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnalyticsSnapshot extends Model
{
    use HasFactory;

    protected $table = 'gup_analytics_snapshots';

    protected $fillable = [
        'id_ciudadano',
        'score_salud',
        'score_vivienda',
        'score_educacion',
        'score_alimentacion',
        'score_empleo',
        'icv_total',
        'fecha_corte',
    ];

    protected $casts = [
        'score_salud' => 'decimal:2',
        'score_vivienda' => 'decimal:2',
        'score_educacion' => 'decimal:2',
        'score_alimentacion' => 'decimal:2',
        'score_empleo' => 'decimal:2',
        'icv_total' => 'decimal:2',
        'fecha_corte' => 'date',
    ];

    public function ciudadano()
    {
        return $this->belongsTo(Ciudadano::class, 'id_ciudadano');
    }
}

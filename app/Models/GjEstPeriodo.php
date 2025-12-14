<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class GjEstPeriodo extends Model
{
    use HasFactory, Auditable;

    protected $table = 'gj_est_periodos';

    protected $fillable = [
        'nombre',
        'fecha_inicio',
        'fecha_fin',
        'estado',
    ];

    public function dignatarios()
    {
        return $this->hasMany(GjEstDignatario::class, 'id_periodo');
    }
}

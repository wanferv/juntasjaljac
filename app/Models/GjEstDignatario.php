<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;
use App\Models\Junta;
use App\Models\Ciudadano;
use App\Models\GjEstCargo;
use App\Models\GjEstPeriodo;

class GjEstDignatario extends Model
{
    use HasFactory, Auditable;

    protected $table = 'gj_est_dignatarios';

    protected $fillable = [
        'id_junta',
        'id_ciudadano',
        'id_cargo',
        'id_periodo',
        'fecha_posesion',
        'fecha_retiro',
        'foto_oficial',
        'estado',
        'observaciones',
    ];

    public function junta()
    {
        return $this->belongsTo(Junta::class, 'id_junta');
    }

    public function ciudadano()
    {
        return $this->belongsTo(Ciudadano::class, 'id_ciudadano');
    }

    public function cargo()
    {
        return $this->belongsTo(GjEstCargo::class, 'id_cargo');
    }

    public function periodo()
    {
        return $this->belongsTo(GjEstPeriodo::class, 'id_periodo');
    }
}

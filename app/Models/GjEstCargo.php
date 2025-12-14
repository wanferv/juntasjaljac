<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;
use App\Models\TipoJunta;

class GjEstCargo extends Model
{
    use HasFactory, Auditable;

    protected $table = 'gj_est_cargos';

    protected $fillable = [
        'nombre',
        'id_tipo_junta',
        'nivel_jerarquico',
        'es_unipersonal',
    ];

    public function tipoJunta()
    {
        return $this->belongsTo(TipoJunta::class, 'id_tipo_junta');
    }

    public function dignatarios()
    {
        return $this->hasMany(GjEstDignatario::class, 'id_cargo');
    }
}

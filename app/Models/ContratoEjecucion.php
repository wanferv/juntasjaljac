<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContratoEjecucion extends Model
{
    use HasFactory;

    protected $table = 'gj_doc_contratos_ejecuciones';

    protected $fillable = [
        'id_contrato',
        'id_documento',
        'evento_disparador',
        'condiciones_evaluadas',
        'condiciones_cumplidas',
        'acciones_ejecutadas',
        'resultado',
        'ejecutado_at',
    ];

    protected $casts = [
        'condiciones_evaluadas' => 'array',
        'condiciones_cumplidas' => 'boolean',
        'acciones_ejecutadas' => 'array',
        'ejecutado_at' => 'datetime',
    ];

    public function contrato()
    {
        return $this->belongsTo(ContratoDocumento::class, 'id_contrato');
    }

    public function documento()
    {
        return $this->belongsTo(Documento::class, 'id_documento');
    }
}

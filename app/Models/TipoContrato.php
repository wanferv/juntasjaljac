<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoContrato extends Model
{
    use HasFactory;

    protected $table = 'gj_doc_tipos_contrato';

    protected $fillable = [
        'name',
        'descripcion',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function contratos()
    {
        return $this->hasMany(ContratoDocumento::class, 'id_tipo_contrato');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Documento extends Model
{
    use HasFactory, Auditable;

    protected $table = 'gj_doc_documentos';

    protected $fillable = [
        'name',
        'anexo_documento',
        'hash',
        'id_tipo_documento',
        'id_junta',
        'version',
        'id_user_registro',
        'id_estado_documento',
    ];

    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocumento::class, 'id_tipo_documento');
    }

    public function estadoDocumento()
    {
        return $this->belongsTo(EstadoDocumento::class, 'id_estado_documento');
    }

    public function junta()
    {
        return $this->belongsTo(Junta::class, 'id_junta'); // Assuming Junta model exists
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_user_registro');
    }

    public function firmas()
    {
        return $this->hasMany(FirmaDigital::class, 'id_documento');
    }
}

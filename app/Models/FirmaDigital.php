<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FirmaDigital extends Model
{
    use HasFactory;

    protected $table = 'gj_doc_firmas_digitales';

    protected $fillable = [
        'id_documento',
        'id_usuario_firmante',
        'hash_firma',
        'comentario',
        'firmado_at',
    ];

    protected $casts = [
        'firmado_at' => 'datetime',
    ];

    public function documento()
    {
        return $this->belongsTo(Documento::class, 'id_documento');
    }

    public function firmante()
    {
        return $this->belongsTo(\App\Models\User::class, 'id_usuario_firmante');
    }

    /**
     * Genera el hash de la firma digital
     */
    public static function generarHashFirma($documentoId, $usuarioId)
    {
        $data = $documentoId . $usuarioId . now()->timestamp . config('app.key');
        return hash('sha256', $data);
    }
}

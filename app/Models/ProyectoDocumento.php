<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProyectoDocumento extends Model
{
    protected $table = 'gup_proyectos_documentos';

    protected $fillable = [
        'id_proyecto',
        'nombre',
        'descripcion',
        'tipo',
        'ruta_archivo',
        'mime_type',
        'tamanio',
        'visible_publico',
        'uploaded_by'
    ];

    protected $casts = [
        'visible_publico' => 'boolean',
        'tamanio' => 'integer'
    ];

    public function proyecto()
    {
        return $this->belongsTo(ProyectoComunitario::class, 'id_proyecto');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getTamanioFormateadoAttribute()
    {
        $bytes = $this->tamanio;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}

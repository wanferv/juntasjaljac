<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Auditable;

class Miembro extends Model
{
    use HasFactory;
    use Auditable;

    protected $table = 'gj_ju_miembros';

    protected $fillable = [
        'id_ciudadano',
        'id_junta',
        'id_tipo_miembro',
        'fecha_inscripcion',
        'anexo_cedula',
        'anexo_foto',
        'id_user_registra',
        'id_estado_miembro',
    ];

    protected $casts = [
        'fecha_inscripcion' => 'date',
    ];

    public function ciudadano()
    {
        return $this->belongsTo(Ciudadano::class, 'id_ciudadano');
    }

    public function junta()
    {
        return $this->belongsTo(Junta::class, 'id_junta');
    }

    public function usuarioRegistra()
    {
        return $this->belongsTo(User::class, 'id_user_registra');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoMiembro::class, 'id_estado_miembro');
    }

    public function tipoMiembro()
    {
        return $this->belongsTo(TipoMiembroJunta::class, 'id_tipo_miembro');
    }
}

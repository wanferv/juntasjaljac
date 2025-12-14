<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class DatosCiudadano extends Model
{
    use Auditable;

    protected $table = 'gup_dt_datos_ciudadanos';
    
    protected $fillable = [
        'id_ciudadano',
        'id_categoria_dato',
        'id_tipo_dato',
        'valor_opcion',
        'id_origen_dato',
        'file_evidencia',
        'id_estado_dato'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relaciones
    public function ciudadano()
    {
        return $this->belongsTo(Ciudadano::class, 'id_ciudadano');
    }

    public function categoria()
    {
        return $this->belongsTo(CategoriaDatoCiudadano::class, 'id_categoria_dato');
    }

    public function tipoDato()
    {
        return $this->belongsTo(TipoDatoCiudadano::class, 'id_tipo_dato');
    }

    public function origen()
    {
        return $this->belongsTo(OrigenDatoCiudadano::class, 'id_origen_dato');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoDatoCiudadano::class, 'id_estado_dato');
    }

    public function opcionSeleccionada()
    {
        return $this->belongsTo(OpcionTipoDatoCiudadano::class, 'valor_opcion');
    }
}

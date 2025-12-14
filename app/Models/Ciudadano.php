<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Ciudadano extends Model
{
    use HasFactory, Auditable;

    protected $table = 'gup_ciudadanos';

    // Columnas reales del dump
    protected $fillable = [
        '1er_nombre',
        '2do_nombre',
        '1er_apellido',
        '2do_apellido',
        'tipo_identificacion_id',
        'numero_identificacion',
        'fecha_nacimiento',
        'genero_id',
        'pais_residencia_id',
        'id_departamento',
        'id_ciudad_reside',
        'id_zona',
        'id_comuna',
        'id_corregimiento',
        'id_veredad',
        'id_barrio',
        'direccion',
        'numero_contacto',
        'email',
    'ocupacion_id',
        'id_estado_civil',
        'id_grupo_etnico',
        'id_comunidades_asociacion',
        'id_nivel_educativo',
        'id_nivel_ingresos',
        'id_situacion_laboral',
    // Campo eliminado 'id_ocupacion' ya no existe
        'id_regimen_salud',
        'id_pension',
        'id_estado_ciudadano',
        'id_usuario_registro',
        // Nuevo campo singular (antes 'observaciones')
        'observacion',
        // Campos no nulos adicionales en la tabla real
        'id_discapacidad',
        'estrato',
        // Campos de validación RENEC
        'validacion_renec_estado',
        'validacion_renec_fecha',
        'validacion_renec_respuesta',
        'validacion_renec_intentos',
        'validacion_renec_coincidencia',
        'validacion_renec_discrepancias'
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'validacion_renec_fecha' => 'datetime',
        'validacion_renec_respuesta' => 'array',
        'validacion_renec_discrepancias' => 'array'
    ];

    // Relaciones básicas
    public function tipoIdentificacion() { return $this->belongsTo(TipoIdentificacion::class, 'tipo_identificacion_id'); }
    public function genero() { return $this->belongsTo(Genero::class, 'genero_id'); }
    public function paisResidencia() { return $this->belongsTo(Pais::class, 'pais_residencia_id'); }
    public function departamento() { return $this->belongsTo(Departamento::class, 'id_departamento', 'id'); }
    public function ciudad() { return $this->belongsTo(Ciudad::class, 'id_ciudad_reside', 'id_ciudad'); }
    public function barrio() { return $this->belongsTo(Barrio::class, 'id_barrio'); }
    public function comuna() { return $this->belongsTo(Comuna::class, 'id_comuna'); }
    public function corregimiento() { return $this->belongsTo(Corregimiento::class, 'id_corregimiento'); }
    public function vereda() { return $this->belongsTo(Vereda::class, 'id_veredad'); }
    public function zona() { return $this->belongsTo(Zona::class, 'id_zona'); }
    public function estadoCivil() { return $this->belongsTo(EstadoCivil::class, 'id_estado_civil'); }
    public function grupoEtnico() { return $this->belongsTo(GrupoEtnico::class, 'id_grupo_etnico'); }
    public function discapacidad() { return $this->belongsTo(Discapacidad::class, 'id_discapacidad'); }
    public function nivelEducativo() { return $this->belongsTo(NivelEducativo::class, 'id_nivel_educativo'); }
    public function ocupacion() { return $this->belongsTo(Ocupacion::class, 'ocupacion_id'); }
    public function nivelIngresos() { return $this->belongsTo(NivelIngreso::class, 'id_nivel_ingresos'); }
    public function situacionLaboral() { return $this->belongsTo(SituacionLaboral::class, 'id_situacion_laboral'); }
    public function regimenSalud() { return $this->belongsTo(RegimenSalud::class, 'id_regimen_salud'); }
    public function comunidadAsociacion() { return $this->belongsTo(TipoComunidad::class, 'id_comunidades_asociacion'); }
    public function pension() { return $this->belongsTo(Pension::class, 'id_pension'); }
    public function estadoCiudadano() { return $this->belongsTo(EstadoCiudadano::class, 'id_estado_ciudadano'); }

    // Relaciones para hogares
    public function hogaresComoCabeza() { return $this->hasMany(Hogar::class, 'id_cabeza_hogar'); }
    public function miembrosHogar() { return $this->hasMany(MiembroHogar::class, 'id_ciudadano'); }

    // Relación con datos ciudadanos
    public function datosCiudadanos()
    {
        return $this->hasMany(DatosCiudadano::class, 'id_ciudadano');
    }

    // Accessor nombre completo
    public function getNombreCompletoAttribute()
    {
        return trim(
            $this->{'1er_nombre'} . ' ' .
            ($this->{'2do_nombre'} ?? '') . ' ' .
            $this->{'1er_apellido'} . ' ' .
            ($this->{'2do_apellido'} ?? '')
        );
    }

    public function analyticsSnapshots()
    {
        return $this->hasMany(AnalyticsSnapshot::class, 'id_ciudadano');
    }
}
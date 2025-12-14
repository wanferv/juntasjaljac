<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\Auditable;

class UbicacionOferta extends Model
{
    use Auditable;

    protected $table = 'gup_o_ubicaciones_oferta';

    protected $fillable = [
        'id_oferta',
        'id_departamento',
        'id_cidudad',
        'id_zona',
        'id_comuna',
        'id_corregimiento',
        'id_veredad',
        'id_barrio',
        'direccion',
        'latitud',
        'longitud',
        'tipo_ubicacion',
        'tipo_area',
        'radio_metros',
        'area_m2',
        'num_vertices',
        'centro_lat',
        'centro_lng',
        'nombre',
        'descripcion',
        'potencial'
    ];

    protected $casts = [
        'latitud' => 'decimal:8',
        'longitud' => 'decimal:8',
        'centro_lat' => 'decimal:8',
        'centro_lng' => 'decimal:8',
        'area_m2' => 'decimal:2',
        'radio_metros' => 'integer',
        'num_vertices' => 'integer',
        'potencial' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function oferta(): BelongsTo
    {
        return $this->belongsTo(Oferta::class, 'id_oferta');
    }

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class, 'id_departamento');
    }

    public function ciudad(): BelongsTo
    {
        // La tabla gen_ciudades tiene PK 'id_ciudad', pero gup_o_ubicaciones_oferta tiene FK 'id_cidudad'
        return $this->belongsTo(Ciudad::class, 'id_cidudad', 'id_ciudad');
    }

    public function zona(): BelongsTo
    {
        return $this->belongsTo(Zona::class, 'id_zona');
    }

    public function comuna(): BelongsTo
    {
        return $this->belongsTo(Comuna::class, 'id_comuna');
    }

    public function corregimiento(): BelongsTo
    {
        return $this->belongsTo(Corregimiento::class, 'id_corregimiento');
    }

    public function vereda(): BelongsTo
    {
        return $this->belongsTo(Vereda::class, 'id_veredad');
    }

    public function barrio(): BelongsTo
    {
        return $this->belongsTo(Barrio::class, 'id_barrio');
    }

    public function getUbicacionCompletaAttribute(): string
    {
        $ubicacion = [];
        if ($this->direccion) $ubicacion[] = $this->direccion;
        if ($this->barrio) $ubicacion[] = $this->barrio->nombre;
        if ($this->ciudad) $ubicacion[] = $this->ciudad->nombre;
        return implode(', ', $ubicacion);
    }

    public function scopeConCoordenadas($query)
    {
        return $query->whereNotNull('latitud')->whereNotNull('longitud');
    }

    public function scopePuntos($query)
    {
        return $query->where('tipo_ubicacion', 'punto');
    }

    public function scopeAreas($query)
    {
        return $query->where('tipo_ubicacion', 'area');
    }

    public function esPunto(): bool
    {
        return $this->tipo_ubicacion === 'punto';
    }

    public function esArea(): bool
    {
        return $this->tipo_ubicacion === 'area';
    }

    public function getAreaFormateada(): ?string
    {
        if (!$this->area_m2) return null;
        $area = $this->area_m2;
        if ($area < 10000) return round($area, 2) . ' m²';
        if ($area < 1000000) return round($area / 10000, 2) . ' hectáreas';
        return round($area / 1000000, 2) . ' km²';
    }
}

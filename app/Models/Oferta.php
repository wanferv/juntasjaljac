<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\Auditable;

class Oferta extends Model
{
    use Auditable;

    protected $table = 'gup_o_ofertas';

    protected $fillable = [
        'nombre_servicio',
        'descripcion',
        'ubicacion',
        'fecha_inicio',
        'fecha_fin',
        'cupos',
        'id_estado'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'cupos' => 'integer'
    ];

    /**
     * Relación con el estado de la oferta
     */
    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoOferta::class, 'id_estado');
    }

    /**
     * Relación muchos a muchos con entidades ofertantes
     */
    public function entidades(): BelongsToMany
    {
        return $this->belongsToMany(
            EntidadOfertante::class,
            'gup_o_entidades_ofertas',
            'id_oferta',
            'id_entidad'
        );
    }

    /**
     * Relación muchos a muchos con categorías de ofertas
     */
    public function categorias(): BelongsToMany
    {
        return $this->belongsToMany(
            CategoriaOferta::class,
            'gup_o_oferta_categoria',
            'id_oferta',
            'id_categoria'
        );
    }

    /**
     * Relación muchos a muchos con población objetivo
     */
    public function poblacionObjetivo(): BelongsToMany
    {
        return $this->belongsToMany(
            PoblacionObjetivo::class,
            'gup_o_oferta_poblacion',
            'id_oferta',
            'id_poblacion'
        );
    }

    /**
     * Alias para poblacionObjetivo (plural)
     */
    public function poblacionesObjetivo(): BelongsToMany
    {
        return $this->poblacionObjetivo();
    }

    /**
     * Relación con postulaciones
     */
    public function postulaciones(): HasMany
    {
        return $this->hasMany(PostulacionOferta::class, 'id_oferta');
    }

    /**
     * Relación con ubicaciones
     */
    public function ubicaciones(): HasMany
    {
        return $this->hasMany(UbicacionOferta::class, 'id_oferta');
    }

    /**
     * Relación con requerimientos de la oferta
     */
    public function requerimientos(): HasMany
    {
        return $this->hasMany(OfertaRequerimiento::class, 'id_oferta')->where('activo', 1);
    }

    /**
     * Relación muchos a muchos con tipos de requerimientos
     */
    public function tiposRequerimientos(): BelongsToMany
    {
        return $this->belongsToMany(
            TipoRequerimiento::class,
            'gup_o_oferta_requerimientos',
            'id_oferta',
            'id_tipo_requerimiento'
        )->withPivot(['obligatorio', 'valor_minimo', 'valor_maximo', 'valor_esperado', 'instrucciones', 'orden', 'activo']);
    }

    /**
     * Scope para ofertas activas
     */
    public function scopeActivas($query)
    {
        return $query->where('id_estado', 1);
    }

    /**
     * Scope para ofertas vigentes
     */
    public function scopeVigentes($query)
    {
        return $query->where('fecha_inicio', '<=', now())
                    ->where('fecha_fin', '>=', now());
    }

    /**
     * Accessor para obtener el estado de disponibilidad
     */
    public function getDisponibleAttribute(): bool
    {
        return $this->id_estado === 1 && 
               $this->fecha_inicio <= now() && 
               $this->fecha_fin >= now();
    }

    /**
     * Accessor para cupos disponibles
     */
    public function getCuposDisponiblesAttribute(): int
    {
        $cuposOcupados = $this->postulaciones()
            ->whereIn('id_estado', [3]) // Solo aceptados
            ->count();
            
        return max(0, $this->cupos - $cuposOcupados);
    }

    /**
     * Accessor para name (alias de nombre_servicio)
     */
    public function getNameAttribute(): ?string
    {
        return $this->nombre_servicio;
    }

    /**
     * Verifica si la oferta tiene población objetivo definida
     */
    public function tienePoblacionObjetivo(): bool
    {
        return $this->poblacionObjetivo()->exists();
    }

    /**
     * Verifica si la oferta tiene ubicaciones definidas
     */
    public function tieneUbicaciones(): bool
    {
        return $this->ubicaciones()->exists();
    }

    /**
     * Verifica si la oferta tiene categorías definidas
     */
    public function tieneCategorias(): bool
    {
        return $this->categorias()->exists();
    }

    /**
     * Verifica si la oferta tiene entidades ofertantes
     */
    public function tieneEntidades(): bool
    {
        return $this->entidades()->exists();
    }

    /**
     * Verifica el estado de completitud de la oferta
     * Retorna un array con el estado de cada requisito
     */
    public function verificarCompletitud(): array
    {
        return [
            'poblacion' => $this->tienePoblacionObjetivo(),
            'ubicaciones' => $this->tieneUbicaciones(),
            'categorias' => $this->tieneCategorias(),
            'entidades' => $this->tieneEntidades(),
            'completa' => $this->tienePoblacionObjetivo() && 
                         $this->tieneUbicaciones() && 
                         $this->tieneCategorias() && 
                         $this->tieneEntidades()
        ];
    }

    /**
     * Determina el estado apropiado según la completitud
     * Estados:
     * 1 - Definir Población
     * 2 - Definir Ubicación
     * 3 - Definir Categorías
     * 4 - Definir Entidades
     * 5 - Activa (todos completos)
     */
    public function determinarEstadoSegunCompletitud(): int
    {
        if (!$this->tienePoblacionObjetivo()) {
            return 1; // Definir Población
        }
        
        if (!$this->tieneUbicaciones()) {
            return 2; // Definir Ubicación
        }
        
        if (!$this->tieneCategorias()) {
            return 3; // Definir Categorías
        }
        
        if (!$this->tieneEntidades()) {
            return 4; // Definir Entidades
        }
        
        return 5; // Activa - Todo completo
    }

    /**
     * Actualiza el estado de la oferta según su completitud
     */
    public function actualizarEstadoSegunCompletitud(): bool
    {
        $nuevoEstado = $this->determinarEstadoSegunCompletitud();
        
        if ($this->id_estado != $nuevoEstado) {
            $this->id_estado = $nuevoEstado;
            return $this->save();
        }
        
        return false;
    }
}
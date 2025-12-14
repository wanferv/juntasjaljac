<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hogar extends Model
{
    protected $table = 'gup_h_hogares';
    
    protected $fillable = [
        'id_cabeza_hogar'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relación con el cabeza de hogar
     */
    public function cabezaHogar(): BelongsTo
    {
        return $this->belongsTo(Ciudadano::class, 'id_cabeza_hogar');
    }

    /**
     * Relación con los miembros del hogar
     */
    public function miembros(): HasMany
    {
        return $this->hasMany(MiembroHogar::class, 'id_hogar');
    }

    /**
     * Obtener todos los ciudadanos del hogar (incluyendo cabeza)
     */
    public function todosLosMiembros()
    {
        return $this->miembros()->with(['ciudadano', 'tipoMiembro']);
    }

    /**
     * Verificar si un ciudadano es cabeza de este hogar
     */
    public function esCabeza($ciudadanoId): bool
    {
        return $this->id_cabeza_hogar == $ciudadanoId;
    }

    /**
     * Obtener el total de miembros (incluyendo cabeza)
     */
    public function getTotalMiembrosAttribute(): int
    {
        return $this->miembros()->count() + 1; // +1 por la cabeza de hogar
    }
}
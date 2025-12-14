<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Comision extends Model
{
    use Auditable;
    
    protected $table = 'gup_comisiones';
    
    protected $fillable = [
        'nombre',
        'descripcion',
        'icono',
        'color',
        'activo'
    ];
    
    protected $casts = [
        'activo' => 'boolean'
    ];
    
    /**
     * Relación con dignatarios
     */
    public function dignatarios()
    {
        return $this->hasMany(Dignatario::class, 'id_comision');
    }
    
    /**
     * Scope para comisiones activas
     */
    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }
}

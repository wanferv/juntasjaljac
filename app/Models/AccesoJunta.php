<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class AccesoJunta extends Model
{
    use HasFactory, Auditable;

    protected $table = 'gj_ju_acceso_ajuntas';

    protected $fillable = [
        'id_junta',
        'id_user',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function junta()
    {
        return $this->belongsTo(Junta::class, 'id_junta');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoComunidad extends Model {
    use HasFactory;
    protected $table = 'gup_c_tipos_comunidades';
    protected $fillable = ['name','descripcion'];
    public $timestamps = false;
}

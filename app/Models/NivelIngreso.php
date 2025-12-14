<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NivelIngreso extends Model {
    use HasFactory;
    protected $table = 'gen_nivel_ingresos';
    protected $fillable = ['name'];
    public $timestamps = false;
}

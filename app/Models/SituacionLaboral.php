<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SituacionLaboral extends Model {
    use HasFactory;
    protected $table = 'gen_situacion_laboral';
    protected $fillable = ['name'];
    public $timestamps = false;
}

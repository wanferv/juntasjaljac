<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegimenSalud extends Model {
    use HasFactory;
    protected $table = 'gen_regimen_salud';
    protected $fillable = ['name'];
    public $timestamps = false;
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MateriaPrima extends Model
{
    use HasFactory;
    
    protected $table = "materias_primas";
    protected $primaryKey = "id";
    public $incrementing = true;
    public $timestamps = true;
    
    protected $fillable = ["nombre", "precio_total", "precio_unitario"];
}

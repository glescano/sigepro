<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductoMateriaPrima extends Model
{
    use HasFactory;
    
    protected $table = "productos_materia_prima";
    protected $primaryKey = "id";
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = ["materias_primas_id", "cantidad", "precio", "productos_id"];
}

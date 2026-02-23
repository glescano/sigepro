<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductoManoObra extends Model
{
    use HasFactory;
    
    protected $table = "productos_mano_obra";
    protected $primaryKey = "id";
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = ["manos_obra_id", "minutos", "precio", "productos_id"];
}

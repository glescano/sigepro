<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManoObra extends Model
{
    use HasFactory;
    
    protected $table = "manos_obra";
    protected $primaryKey = "id";
    public $incrementing = true;
    public $timestamps = true;
    
    protected $fillable = ["id", "nombre", "precio_hora"];
}

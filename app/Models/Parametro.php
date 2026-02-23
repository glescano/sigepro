<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parametro extends Model
{
    use HasFactory;
    
    protected $table = "parametros";
    protected $primaryKey = "id";
    public $incrementing = true;
    public $timestamps = true;
    
    protected $fillable = ["nombre", "valor"];
}

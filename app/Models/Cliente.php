<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;
    
    protected $table = "clientes";
    protected $primaryKey = "id";
    public $incrementing = true;
    public $timestamps = true;
    
    protected $fillable = ["apellido", "nombre", "telefono", "email"];
}

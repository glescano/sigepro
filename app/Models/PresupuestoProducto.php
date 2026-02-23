<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresupuestoProducto extends Model
{
    use HasFactory;
    protected $table = "presupuestos_productos";
    protected $primaryKey = "id";
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = ["productos_id", "cantidad", "monto", "presupuestos_id"];
}

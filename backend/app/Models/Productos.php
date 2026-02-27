<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Productos extends Model
{
    protected $table = 'productos';
    protected $fillable = [
        'nombre',
        'stock',
        'precio_compra',
        'precio_venta',
        'cantidad',
        'visibilidad',
        'medida'
    ];
    
}

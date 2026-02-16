<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Animales extends Model
{
    protected $table = 'Animales';

    protected $fillable = [
        'nombre',
        'visibilidad'
    ];
    
}

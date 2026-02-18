<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicios extends Model
{
    protected $table = 'Servicios';

    protected $fillable = [
        'nombre',
        'tipo',
        'visibilidad'
    ];
}

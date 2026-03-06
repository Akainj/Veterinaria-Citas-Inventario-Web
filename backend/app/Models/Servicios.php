<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Servicios extends Model
{
    use SoftDeletes;
    
    protected $table = 'Servicios';

    protected $fillable = [
        'nombre',
        'tipo',
        'visibilidad'
    ];
}

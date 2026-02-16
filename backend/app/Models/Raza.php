<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Animales;
/*
cuando esten las mascotas
*/ 
// App\Models\Mascota

class Raza extends Model
{
    protected $table = 'Razas';
    
    protected $fillable = [
        'nombre',
    ];

    /*
    public function mascotas(){
        return $this->hasMany(Mascota::class);
    }
    */

    public function animal()
    {
        return $this->belongsTo(Animales::class);
    }
}

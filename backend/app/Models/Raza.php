<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Animales;
use App\Models\Mascota;

class Raza extends Model
{
    protected $table = 'Razas';
    
    protected $fillable = [
        'nombre',
        'animal_id',
        'visibilidad'
    ];

    
    public function mascotas(){
        return $this->hasMany(Mascota::class);
    }

    public function animal()
    {
        return $this->belongsTo(Animales::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animales extends Model
{
    protected $table = 'Animales';

    protected $fillable = [
        'nombre',
        'visibilidad'
    ];
    public function razas():HasMany{
        return $this->hasMany(Raza::class,'id_animal','id');
    }
}

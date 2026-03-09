<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mascota extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'mascotas';

    protected $fillable = [
        'nombre',
        'sexo',
        'peso',
        'descripcion',
        'fecha_nacimiento',
        'visibilidad',
        'raza_id',
        'cliente_id'
    ];

    public function raza()
    {
        return $this->belongsTo(Raza::class, 'raza_id', 'id');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id', 'id');
    }

    public function citas():HasMany{
        return $this->hasMany(Cita::class,'mascota_id','id');
    }
}

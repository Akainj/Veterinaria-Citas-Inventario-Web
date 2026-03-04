<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mascota extends Model
{
    use SoftDeletes;

    protected $table = 'Mascotas';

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
}

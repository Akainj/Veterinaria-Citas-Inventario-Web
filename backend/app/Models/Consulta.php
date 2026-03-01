<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// la clase de cita
// use App\Models\Cita;

class Consulta extends Model
{
    protected $fillable = [
        'pre_diagnostico',
        'descripcion_consulta',
        'indicaciones',
        'cita_id',
        'total_servicios',
        'total_producto',
        'total',
    ];

    public function cita()
    {
        // falta la clase de cita
        return $this->belongsTo(Cita::class);
    }
}

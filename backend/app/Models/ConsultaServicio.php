<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Servicio;
use App\Models\Consulta;
class ConsultaServicio extends Model
{
    protected $fillable = [
        'servicio_id',
        'consulta_id',
        'detalles_servicio',
        'precio_servicio',
        'precio_producto',
        'total'
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class);
    }

    public function consulta()
    {
        return $this->belongsTo(Consulta::class);
    }
}

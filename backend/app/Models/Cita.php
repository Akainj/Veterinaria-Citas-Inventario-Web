<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Cita extends Model
{
    protected $table = 'citas';
    protected $fillable = [
        'fecha',
        'mascota_id',
        'estado',
        'tipo',
        'descripcion',
        'horario_trabajador_id',
        
    ];

    protected $casts = [
        'fecha'=>'date'
    ];
    public function mascota():BelongsTo{
        return $this->belongsTo(Mascota::class,'mascota_id');
    }

}

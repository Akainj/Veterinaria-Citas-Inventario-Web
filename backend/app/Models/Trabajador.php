<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trabajador extends Model
{
    //use SoftDeletes;

    protected $table = 'trabajadores';

    protected $fillable = [
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    
    public function horarios():BelongsToMany{
        return $this->belongsToMany(Horario::class,'horario_trabajador','trabajador_id','horario_id')->withPivot('asignado')->withTimestamps();
    }

    public function horarioTrabajadores():HasMany{
        return $this->hasMany(TrabajadorHorario::class,'trabajador_id');
    }
}

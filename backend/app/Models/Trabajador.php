<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Trabajador extends Model
{
protected $table = 'trabajadors';


public function user():BelongsTo{
    return $this->belongsTo(User::class,'usuario_id','id');
}
}

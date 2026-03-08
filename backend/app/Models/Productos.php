<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ConsultaServicio;

class Productos extends Model
{ 
    use HasFactory, SoftDeletes;
    protected $table = 'productos';
    protected $fillable = [
        'nombre',
        'stock',
        'precio_compra',
        'precio_venta',
        'cantidad',
        'marca',
        'visibilidad',
        'medida'
    ];
    
    public function scopeFilter($query,$request):Builder{
      return $query->where('deleted_at','=',null)
                 ->when($request->nombre,function($q) use ($request){
                     $q->where('nombre','like','%'.$request->nombre.'%');
                 })
                 ->when($request->precio_venta,function($q) use ($request){
                     $q->where('precio_venta','=',$request->precio_venta);
                 })
                 ->when($request->precio_compra,function($q) use ($request){
                     $q->where('precio_compra','=',$request->precio_compra);
                 })
                 ->when($request->medida,function($q) use ($request){
                     $q->where('medida',$request->medida);
                 })->when($request->stock,function($q) use ($request){
                     $q->where('stock','=',$request->stock);
                 })
                 ->when($request->cantidad,function($q) use ($request){
                     $q->where('cantidad','=',$request->cantidad);
                 })
                 ->when($request->visibilidad,function($q) use ($request){
                     $q->where('visibilidad',$request->visibilidad);
                 });
    }

    // relacion de muchos a muchos con consultaservicio
    public function consultaServicios()
    {
        return $this->belongsToMany(ConsultaServicio::class, 'consulta_servicios_productos')
                    ->withPivot('cantidad_usada', 'tipo_venta', 'subtotal')
                    ->withTimestamps();
    }
}

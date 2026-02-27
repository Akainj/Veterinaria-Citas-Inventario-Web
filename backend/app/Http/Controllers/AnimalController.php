<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnimalRequest;
use App\Models\Animales;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
class AnimalController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $animales = Animales::where('visibilidad','!=','removido')->paginate(15);
        return $this->Respuesta($animales,'15 animales',200,null);
    }

    public function search(){
        //TODO: Falta analizar como se va a buscar y los filtros que se usaran
    }

    public function store(AnimalRequest $request)
    {
        $animal = Animales::create(['nombre'=>$request->nombre,]);
        return $this->Respuesta($animal,'Animal creado correctamente',201,null);
    }

    public function update(AnimalRequest $request,$id)
    {
        $request->validate([
        'visibilidad'=>['required','in:visible,invisible,removido']
        ],[
        'visibilidad.required'=>'La visibilidad es requerida',
        'visibilidad.in'=>'La visibilidad debe ser visible, invisible o removido'
        ]);
        $animal = Animales::where('visibilidad','!=','removido')->find($id);
        if(!$animal){
            return $this->Respuesta(null,'Animal no encontrado',404,'not found');
        }
        $animal->update([
            'nombre'=>$request->nombre,
            'visibilidad'=>$request->visibilidad]);
        return $this->Respuesta($animal,'Animal actualizado correctamente',200,null);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnimalFilterRequest;
use App\Http\Requests\AnimalRequest;
use App\Http\Resources\AnimalResource;
use App\Models\Animales;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
class AnimalController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $animales = Animales::where('visibilidad','!=','removido')->paginate(15);
        return $this->Respuesta(AnimalResource::collection($animales),'15 animales',200,null);
    }

    public function search(AnimalFilterRequest $request){
       $animales = Animales::Filter($request)->paginate(15);
       if($animales->isEmpty()){
        return $this->Respuesta(null,'No se encontraron animales con los filtros proporcionados',404,'not found');
       }
       return $this->Respuesta(AnimalResource::collection($animales),'Animales filtrados',200,null);
    }

    public function store(AnimalRequest $request)
    {
        $animal = Animales::create(['nombre'=>$request->nombre,]);
        return $this->Respuesta(new AnimalResource($animal),'Animal creado correctamente',201,null);
    }

    public function update(AnimalRequest $request,$id)
    {
        $request->validate([
        'visibilidad'=>['required','in:visible,invisible']
        ],[
        'visibilidad.required'=>'La visibilidad es requerida',
        'visibilidad.in'=>'La visibilidad debe ser visible o invisible'
        ]);
        $animal = Animales::where('deleted_at','!=',null)->find($id);
        if(!$animal){
            return $this->Respuesta(null,'Animal no encontrado',404,'not found');
        }
        $animal->update([
            'nombre'=>$request->nombre,
            'visibilidad'=>$request->visibilidad]);
        return $this->Respuesta(new AnimalResource($animal),'Animal actualizado correctamente',200,null);
    }

    public function delete($id){
        $animal = Animales::find($id);
        if(!$animal){
            return $this->Respuesta(null,'Animal no encontrado',404,'not found');
        }
        $animal->delete();
        return $this->Respuesta(null,'Animal eliminado correctamente',200,null);
    }
}

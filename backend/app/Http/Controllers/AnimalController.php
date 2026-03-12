<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnimalFilterRequest;
use App\Http\Requests\AnimalRequest;
use App\Http\Resources\AnimalResource;
use App\Models\Animales;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
class AnimalController extends Controller
{
    use ApiResponse, AuthorizesRequests;

    public function index()
    {
        /*
        $this->authorize('viewAny', [Animales::class]);
        $animales = Animales::where('visibilidad','!=','removido')->paginate(15);
        return $this->Respuesta(AnimalResource::collection($animales),'15 animales',200,null);
        */

        $animales = Animales::all();
        return response()->json($animales, 200);
    }

    public function search(AnimalFilterRequest $request){
        /*
        $this->authorize('viewAny', [Animales::class]);
        $animales = Animales::Filter($request)->paginate(15);
        if($animales->isEmpty()){
            return $this->Respuesta(null,'No se encontraron animales con los filtros proporcionados',404,'not found');
        }
        return $this->Respuesta(AnimalResource::collection($animales),'Animales filtrados',200,null);
        */

        $animales = Animales::Filter($request)->paginate(15);
        if($animales->isEmpty()) return response('No se encontró', 404);
        else return response()->json($animales, 200);
    }

    public function store(AnimalRequest $request)
    {
        /*
        $this->authorize('create', [Animales::class]);
        $animal = Animales::create(['nombre'=>$request->nombre,]);
        return $this->Respuesta(new AnimalResource($animal),'Animal creado correctamente',201,null);
        */

        $animal = Animales::create(['nombre'=>$request->nombre,]);
        return response()->json($animal, 201);
    }

    public function update(AnimalRequest $request,$id)
    {
        /*
        $this->authorize('update', [Animales::class]);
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
        */

        $request->validate([
        'visibilidad'=>['required','in:visible,invisible']
        ],[
        'visibilidad.required'=>'La visibilidad es requerida',
        'visibilidad.in'=>'La visibilidad debe ser visible o invisible'
        ]);
        $animal = Animales::where('deleted_at','!=',null)->find($id);
        if(!$animal){
            return response()->json('No se encontró', 404);
        }
        $animal->update([
            'nombre'=>$request->nombre,
            'visibilidad'=>$request->visibilidad]);
        return response()->json($animal, 200);
    }

    public function delete($id){
        $this->authorize('delete', [Animales::class]);
        $animal = Animales::find($id);
        if(!$animal){
            return $this->Respuesta(null,'Animal no encontrado',404,'not found');
        }
        $animal->delete();
        return $this->Respuesta(null,'Animal eliminado correctamente',200,null);
    }

    public function switchState($id){
        $animal = Animales::findOrFail($id);
        $animal->visibilidad = $animal->visibilidad === 'visible' ? 'invisible' : 'visible';
        $animal->save();
        return response()->json($animal, 200);
    }
}

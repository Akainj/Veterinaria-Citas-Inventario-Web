<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servicios;
use App\Http\Resources\ServicioResource;
use App\Http\Requests\ServicioRequest;
use App\Http\Requests\ServicioFilterRequest;
use Illuminate\Support\Facades\Log;
use App\Traits\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ServiciosController extends Controller
{
    use ApiResponse,AuthorizesRequests;

    public function index(Request $request)
    {
        /*
       $this->authorize('viewAny',Servicios::class);
       $servicios = Servicios::where('deleted_at','=',null) ->paginate(15);
         if($servicios->isEmpty()){
            return $this->Respuesta(null,'No se encontraron servicios',404,null);
        }
        return $this->Respuesta(ServicioResource::collection($servicios),'15 servicios',200,null);
        */

        $servicios = Servicios::all();
        return response()->json($servicios, 200);
    }

    //Crea un nuevo servicio en la base de datos
    public function store(ServicioRequest $request)
    {
        
          /*$this->authorize('create',Servicios::class);
          $servicio = Servicios::create($request->validated());
          return $this->Respuesta(new ServicioResource($servicio),'Servicio creado correctamente',201,null);    
          */

          $servicio = Servicios::create($request->validated());
          return response()->json($servicio, 201);
    }
          

    
    public function search(ServicioFilterRequest $request){
        $this->authorize('viewAny',[Servicio::class]);
        $servicios = Servicio::Filter($request)->paginate(15);
        if($servicios->isEmpty()){
            return $this->Respuesta(null,'No se encontraron servicios con los criterios de búsqueda',404,null);
        }
        return $this->Respuesta(ServicioResource::collection($servicios),'servicios encontrados',200,null);
    }

    //Actualiza un servicio existente.
    public function update(ServicioRequest $request, $id)
    {
        $this->authorize('update',Servicios::class);
        $servicios = Servicios::where('deleted_at','=',null) ->find($id);
         if(!$servico){
            return $this->Respuesta(null,'Servicio no encontrado',404,null);
        }
        $servicio->update($request->validated());
        return $this->Respuesta(new ServicioResource($Servicio),'Servicio actualizado correctamente',200,null);
    }

    //Elimina permanentemente (Hard Delete) un servicio de la base de datos
    public function destroy($id)
    {
        $this->authorize('delete',Servicios::class);
        $servicios = Servicios::where('deleted_at','=',null) ->find($id);
      if(!$servico){
            return $this->Respuesta(null,'Servicio no encontrado',404,null);
        }
       $servicio->delete();
        return $this->Respuesta($Servicio,'Servicio eliminado correctamente',200,null);
    }

    public function cambiarEstado($id)
    {
         $this->authorize('CambiarEstado',Servicios::class);
            $servicios = Servicios::where('deleted_at','=',null) ->find($id);
            if(!$servico){
            return $this->Respuesta(null,'Servicio no encontrado',404,null);
        }
        $nuevoEstado = $servicio->visibilidad == 'visible' ? 'invisible' : 'visible';
        $servicio ->visibilidad=$nuevoEstado;
        $servicio->save();
        return $this->Respuesta($Servicio,'Servicio actualizado correctamente',200,null);
    }
}
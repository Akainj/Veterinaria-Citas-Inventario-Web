<?php

namespace App\Http\Controllers;

use App\Http\Requests\CitaRequest;
use App\Http\Resources\CitaResource;
use Illuminate\Http\Request;
use App\Models\Cita;
use App\Models\Mascota;
use App\Models\TrabajadorHorario;
use App\Services\CitaService;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Auth\Access\AuthorizationException;
class CitaController extends Controller
{
    use ApiResponse, AuthorizesRequests;
    public function index(Request $request,$id){
        $cita = Cita::findOrFail($id);
        try{
            $this->authorize('view',[$cita]);
            
            return $this->Respuesta($cita,'todas las citas',200,null);
        }catch(AuthorizationException $e){
        return $this->Respuesta(null,'no autorizado',403,$e);
        }
    }

    public function store(CitaRequest $request){
        $mascota = Mascota::findOrFail($request->mascota_id);
        try{
            $this->authorize('createCita',[$mascota,$request]);
           // return $this->Respuesta('new CitaResource($cita)', 'Cita creada exitosamente', 201,null);
            $cita = Cita::create($request->validated());
            return $this->Respuesta(new CitaResource($cita), 'Cita creada exitosamente', 201,null);
        }catch(AuthorizationException $e){
            return $this->Respuesta(null, 'No tienes permiso para crear una cita para esta mascota', 403,$e->getMessage());
        }

    }

    public function search(Request $request){
        try{
        //$this->authorize('search',Cita::class);
        $citas = Cita::Filter($request)->paginate(15);
        return $this->Respuesta($citas,'citas encontradas',200,null);
        }catch(AuthorizationException $e){
            return $this->Respuesta(null,'no autorizado',403,$e);
        }
    }

    public function update(CitaRequest $request, $id){
        $cita = Cita::With('mascota')->findOrFail($id);
        $this->authorize('update',[$cita,$request]);
        $citaservice = new CitaService();
        return $this->Respuesta(new CitaResource($citaservice->updateCita($cita,$request)),'cita actualizada',200,null);
    }

    public function cancel($id){
        $cita = Cita::findOrFail($id);
        try{
            $this->authorize('cancel',$cita);
        $cita->update(['estado'=>'cancelada']);
        return $this->Respuesta(new CitaResource($cita),'cita cancelada',200,null);
        }
        catch(AuthorizationException $e){
            return $this->Respuesta(null,'no se pudo cancelar la cita',403,$e->getMessage());
        }
    }

    public function changeStatus(Request $request, $id){
        // Lógica para cambiar el estado de una cita por su ID
    }

}

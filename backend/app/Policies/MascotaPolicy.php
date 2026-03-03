<?php

namespace App\Policies;

use App\Models\Cita;
use App\Models\Mascota;
use App\Models\User;
use App\Models\TrabajadorHorario;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;

class MascotaPolicy
{


    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Mascota $mascotas): bool
    {

        return false;
    }


    public function createCita(User $user, Mascota $mascota, Request $request): bool
    {    
        $trabajador = TrabajadorHorario::findOrFail($request->horario_trabajador_id);   
        $citas = Cita::where('horario_trabajador_id', $trabajador->id)->where('fecha', $request->fecha)->first();
        $now = now();

        if ($user->hasRol('trabajador') && $user->trabajador->id !== $trabajador->trabajador_id) {
             throw new AuthorizationException('No puedes usar un horario que no te pertenece');
        }

        if($citas||$trabajador->asignado =='desasignado' ){
            throw new AuthorizationException('El trabajador no esta disponible a esa hora');
        }

        $fecha = Carbon::parse($request->fecha.' '.$trabajador->horario->inicio_hora);
        
        if(($user->hasRol('cliente'))){

            if($mascota->cliente_id !== $user->cliente->id){
            throw new AuthorizationException('solo puedes agendar cita a mascotas que te pertenencen');
            }
            if(!$fecha->greaterThan($now->copy()->addHour())){
            throw new AuthorizationException('Solo se puede reservar con al menos una hora de anticipacion');
            }
            return true;
        }
        if($user->hasRol('trabajador') || $user->hasRol('administrador')){
            if(!$fecha->greaterThan($now)){
                throw new AuthorizationException('la reserva debe ser en una hora valida y dia valido');
            }
            return true;
        }
        return false;
    }


    public function update(User $user, Mascota $Mascotas): bool
    {
        return false;
    }


    public function delete(User $user, Mascota $mascotas): bool
    {
        return false;
    }

 
    public function restore(User $user, Mascota $mascotas): bool
    {
        return false;
    }


 
}

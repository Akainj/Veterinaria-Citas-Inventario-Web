<?php

namespace App\Policies;

use App\Models\Cita;
use App\Models\Mascota;
use App\Models\TrabajadorHorario;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;

class CitaPolicy
{
    /*
    public function acceptedDay(user $user, Cita $cita, Carbon $date): bool
    {
        return ($date->startOfDay()->diffInDays(Carbon::now()->startOfDay(),true)>1);
    }    

    public function acceptedDayWorker(user $user, Cita $cita, Carbon $date): bool
    {
        if ($date->startOfDay()->diffInDays(Carbon::now()->startOfDay(), false)<0) {
            return true;
        }
        return false;
    }

    public function canWorkerDo(User $user, Cita $cita):bool{
        if($user->hasRol('administrador') || $user->hasRol('trabajador')){
            return true;
        }
        return false;
    }
    public function canClienteDo(User $user,Cita $cita,string $ability):bool
    {
        if(!$user->hasRol('cliente')){
            return false;
        }
        switch($ability){
            case 'modify': {
                if ($cita->fecha->diffInDays(Carbon::now(),true)>1 && $cita->fecha->isFuture() && $cita->mascota->cliente_id == $user->cliente->id){
                return true;
                }
            }
            break;
            case 'view': {
                if($cita->mascota->cliente_id == $user->cliente->id){
                    return true;
                }
            }
        }
        return false;
    }

*/
    public function viewAny(User $user): bool
    {
       return false;
    }


    public function view(User $user, Cita $cita): bool
    {
        if(($user->hasRol('cliente') && $cita->mascota->cliente_id == $user->cliente->id)){
            return true;
        }
        if($user->hasRol('administrador')|| $user->hasRol('trabajador')){
            return true;
        }
     /*   $trabajador = TrabajadorHorario::with('trabajador')->where('id',$cita->horario_trabajador_id)->first();
        
        if($user->hasRol('trabajador') && $trabajador->trabajador->id == $user->trabajador->id){
            return true;
        }*/
       // return true;
       throw new AuthorizationException('el usuario no tiene permisos para ver esta cita');
    }


    public function cancel(User $user,Cita $cita): bool{
        $hora = TrabajadorHorario::where('id','=',$cita->horario_trabajador_id)->first();

        $fecha = $cita->fecha.' '.$hora->horario->inicio_hora;
        $fecha = Carbon::parse($cita->fecha);
        if($user->hasRol('cliente')){
          if(($cita->mascota->cliente_id === $user->cliente->id) && (Carbon::now()->diffInDays($fecha)>1)){
                return true;
          }
          throw new AuthorizationException('el usuario no tiene permisos para cancelar la cita');          
        }   
        if($user->hasRol('administrador')){
                return true;
        }
        throw new AuthorizationException('el usuario no tiene permisos para ajecutar esta accion');
    }

    public function update(User $user, Cita $cita, Request $request): bool
    {
        if($user->hasRol('cliente')){
            $hora = TrabajadorHorario::where('id','=',$cita->horario_trabajador_id)->first();
            $fecha = $cita->fecha.' '.$hora->horario->inicio_hora;
            $fecha = Carbon::parse($cita->fecha);

            if(($cita->mascota->cliente_id == $user->cliente->id) && (Carbon::now()->diffInDays($fecha)>1)){
                return true;
            }
            throw new AuthorizationException('el plazo para realizar cualquier cambio en la cita expiro, contacte al administrador');
        }
        if($user->hasRol('administrador')){
            $mascota = Mascota::findOrFail($request->mascota_id);
            if($cita->mascota->cliente_id != $mascota->cliente_id){
            throw new AuthorizationException('solo se pueden agendar mascotas del cliente con la cita original');
            }
            if($cita->horario_trabajador_id != $request->horario_trabajador_id || $cita->fecha != $request->fecha){
                $disponibilidad = Cita::where('horario_trabajador_id',$request->horario_trabajador_id)->where('fecha',$request->fecha)->where('id','!=',$cita->id)->exists();
                if($disponibilidad){
                    throw new AuthorizationException('este trabajador ya tiene una cita agendada a esa hora y a esa fecha');
                }
            }
            return true;
        }

        throw new AuthorizationException('el usuario no tiene permisos para actualizar la cita');
    }

}

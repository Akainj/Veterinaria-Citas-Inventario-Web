<?php
namespace App\Services;

use App\Models\Cita;
use App\Models\Mascota;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\TrabajadorHorario;
use App\Exceptions\CitaException;

class CitaService{
    public function __construct()
    {
        // Constructor vacío
    }

    public function getCita($id)
    {
        // Lógica para obtener una cita por su ID
        return "Detalles de la cita con ID: $id";
    }
    public function CancelCita($cita,$request)
    {
        if($cita->consulta || $cita->estado == 'cancelada' || $cita->estado =='realizada'){
            throw new CitaException('el estado actual de la cita no permite generar cancelaciones');
        }
        $user = $request->user();
        if($user->hasRol('cliente')){
         $fecha = Carbon::parse($cita->fecha->format('Y-m-d').' '.$cita->horarioTrabajador->horario->inicio_hora);
            if($fecha->lessThanOrEqualTo(now()->addDay())){
            throw new CitaException('El plazo para hacer alguna modificacion a la cita a caducado, contacte con el trabajador');
            }
            if($cita->mascota->cliente->id != $user->cliente->id){
                throw new CitaException('No puedes cancelar citas que no te pertenecen');
            }
            $cita->update(['estado'=>'cancelada']);
            return $cita;
        }

        if($user->hasRol('trabajador')){
            if($cita->horarioTrabajador->trabajador->id != $user->trabajador->id){
                throw new CitaException('No puedes cancelar citas que no te pertenecen');
            }
            $cita->update(['estado'=>'cancelada']);
            return $cita;
        }

        if($user->hasRol('administrador')){
            $cita->update(['estado'=>'cancelada']);
            return $cita;
        }
        throw new CitaException('Error al cancelar la cita');
    }

    public function updateCita(Cita $cita,Request $request)
    {
        $disponibilidad = Cita::where('horario_trabajador_id',$request->horario_trabajador_id)->where('fecha',$request->fecha)->where('id','!=',$cita->id)->where('estado','agendada')->orWhere('estado','en_proceso')->exists();
        if($disponibilidad){
             throw new CitaException('este trabajador ya tiene una cita agendada a esa hora y a esa fecha');
        }

        if($cita->estado !='agendada'){
            throw new CitaException('Error en la modificacion de la cita');
        }

        $mascota = Mascota::findOrFail($request->mascota_id);
        if($cita->mascota->cliente_id != $mascota->cliente_id){
            throw new CitaException('No se permite añadir otra mascota que no le pertenezca al cliente original de la cita');
        }

        $user = $request->user();
        $hora = TrabajadorHorario::where('id','=',$cita->horario_trabajador_id)->first();
        $fecha = Carbon::parse($cita->fecha->format('Y-m-d').' '.$hora->horario->inicio_hora);
        
        if($user->hasRol('cliente')){
           
            if($fecha->lessThanOrEqualTo(now()->addDay())){
            throw new CitaException('El plazo para hacer alguna modificacion a la cita a caducado, contacte con el trabajador');
            }

            $cita->update([
                 'descripcion'=>$request->descripcion,
            ]);
             return $cita;
        }

        $horario = TrabajadorHorario::where('id','=',$request->horario_trabajador_id)->where('asignado','asignado')->first();
        if(!$horario){
            throw new CitaException('el horario no es valido o esta desasignado, contacte con el administrado');
        }
         if($user->hasRol('trabajador')){
            if($user->trabajador->id != $horario->trabajador->id){
                throw new CitaException('El horario seleccionado no le pertenece a este trabajador');
            }
            $cita->update($request->validated());
            return $cita;
         }   

         if($request->user()->hasRol('administrador')){
            $cita->update($request->validated());
            return $cita;
        }
        
    }
    
    public function changeStatus(Cita $cita,Request $request)
    {
        $cita->update(['estado'=>$request->estado]);
        return $cita;
    }

    public function index(Request $request){
        $user= $request->user();
        if($user->hasRol('cliente')){
            return Cita::with('mascota','horarioTrabajador.trabajador.user','consulta')->whereHas('mascota',function($query) use ($user){
                $query->where('cliente_id','=',$user->cliente->id);
            })->paginate(15);
        }

        if($user->hasRol('trabajador')){
            return Cita::with('mascota','horarioTrabajador.trabajador','consulta','mascota.cliente.user')->whereHas('horarioTrabajador',function($query) use ($user){
                $query->where('trabajador_id','=',$user->trabajador->id);
            })->paginate(15);
        }
        if($user->hasRol('administrador')){
            return Cita::with('mascota','horarioTrabajador.trabajador.user','consulta','mascota.cliente.user')->paginate(15);
        }
        throw new CitaException('Error al obtener las citas');
    }

    public function search(Request $request)
{
    $user = $request->user();

    if ($user->hasRol('cliente')) {

        return Cita::query()
            ->with([
                'mascota',
                'mascota.raza',
                'mascota.raza.animal',
                'horarioTrabajador.trabajador.user',
                'consulta'
            ])
            //mascota
            ->whereHas('mascota', function ($query) use ($user, $request) {
                $query->where('cliente_id', $user->cliente->id)
                    ->when($request->mascota, function ($q) use ($request) {
                        $q->where('nombre', 'like', '%' . $request->mascota . '%');
                    });
            })
            //razas
            ->when($request->raza, function ($query) use ($request) {
                     $query->whereHas('mascota.raza', function ($q) use ($request) {
                        $q->where('nombre', 'like', '%' . $request->raza . '%');
                    });
            })
            //animal
            ->when($request->animal, function ($query) use ($request) {
                     $query->whereHas('mascota.raza.animal', function ($q) use ($request) {
                        $q->where('nombre', 'like', '%' . $request->animal . '%');
                    });
            })
            //trabajador
            ->when($request->trabajador, function ($query) use ($request) {
                $query->whereHas('horarioTrabajador.trabajador.user', function ($q) use ($request) {
                    $q->where('nombre', 'like', '%' . $request->trabajador . '%');
                });
            })      
            //consulta     
            ->when($request->estado, function ($query) use ($request) {
                $query->where('estado', $request->estado);
            })
            //fecha
            ->when($request->fecha, function ($query) use ($request) {
                if ($request->fecha_final) {
                    $query->whereBetween('fecha', [$request->fecha, $request->fecha_final]);
                } else {
                    $query->whereDate('fecha', $request->fecha);
                }
            })
            ->when($request->tipo, function ($query) use ($request) {
                $query->where('tipo', $request->tipo);
            })
            ->paginate(15);
    }

     if ($user->hasRol('administrador')) {

        return Cita::query()
            ->with([
                'mascota',
                'mascota.raza',
                'mascota.raza.animal',
                'mascota.cliente.user',
                'horarioTrabajador.trabajador.user',
                'consulta'
            ])
            //mascota

            ->when($request->mascota, function ($q) use ($request) {
                    $q->where('nombre', 'like', '%' . $request->mascota . '%');
            })
            //razas
            ->when($request->raza, function ($query) use ($request) {
                     $query->whereHas('mascota.raza', function ($q) use ($request) {
                        $q->where('nombre', 'like', '%' . $request->raza . '%');
                    });
            })
            //animal
            ->when($request->animal, function ($query) use ($request) {
                     $query->whereHas('mascota.raza.animal', function ($q) use ($request) {
                        $q->where('nombre', 'like', '%' . $request->animal . '%');
                    });
            })
            //trabajador
            ->when($request->trabajador, function ($query) use ($request) {
                $query->whereHas('horarioTrabajador.trabajador.user', function ($q) use ($request) {
                    $q->where('nombre', 'like', '%' . $request->trabajador . '%');
                });
            })    
            //cliente
            ->when($request->cliente,function($query) use($request){
                $query->whereHas('mascota.cliente.user',function($q) use ($request){
                    $q->where('nombre','like','%'.$request->cliente.'%');
                });
            })
            //consulta     
            ->when($request->estado, function ($query) use ($request) {
                $query->where('estado', $request->estado);
            })
            //fecha
            ->when($request->fecha, function ($query) use ($request) {
                if ($request->fecha_final) {
                    $query->whereBetween('fecha', [$request->fecha, $request->fecha_final]);
                } else {
                    $query->whereDate('fecha', $request->fecha);
                }
            })
            ->when($request->tipo, function ($query) use ($request) {
                $query->where('tipo', $request->tipo);
            })
            ->paginate(15);
    }

    if($user->hasRol('trabajador')){
        return Cita::query()
            ->with([
                'mascota',
                'mascota.raza',
                'mascota.raza.animal',
                'mascota.cliente.user',
                'horarioTrabajador.trabajador.user',
                'consulta'
            ])
            //trabajador
            ->whereHas('horarioTrabajador', function ($query) use ($request,$user) {
                $query->where('trabajador_id','=',$user->trabajador->id)
                ->when($request->trabajador, function ($q) use ($request) {
                    $q->where('nombre', 'like', '%' . $request->trabajador . '%');
                });
            })   

            //mascota
            ->when($request->mascota, function ($q) use ($request) {
                    $q->where('nombre', 'like', '%' . $request->mascota . '%');
            })
            //razas
            ->when($request->raza, function ($query) use ($request) {
                     $query->whereHas('mascota.raza', function ($q) use ($request) {
                        $q->where('nombre', 'like', '%' . $request->raza . '%');
                    });
            })
            //animal
            ->when($request->animal, function ($query) use ($request) {
                     $query->whereHas('mascota.raza.animal', function ($q) use ($request) {
                        $q->where('nombre', 'like', '%' . $request->animal . '%');
                    });
            }) 
            //cliente
            ->when($request->cliente,function($query) use($request){
                $query->whereHas('mascota.cliente.user',function($q) use ($request){
                    $q->where('nombre','like','%'.$request->cliente.'%');
                });
            })
            //consulta     
            ->when($request->estado, function ($query) use ($request) {
                $query->where('estado', $request->estado);
            })
            //fecha
            ->when($request->fecha, function ($query) use ($request) {
                if ($request->fecha_final) {
                    $query->whereBetween('fecha', [$request->fecha, $request->fecha_final]);
                } else {
                    $query->whereDate('fecha', $request->fecha);
                }
            })
            ->when($request->tipo, function ($query) use ($request) {
                $query->where('tipo', $request->tipo);
            })
            ->paginate(15);
    }


    throw new CitaException('Error al obtener las citas');
}
}
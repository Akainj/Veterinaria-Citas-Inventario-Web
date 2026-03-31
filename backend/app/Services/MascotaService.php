<?php
namespace App\Services;

use App\Exceptions\CitaException;
use Illuminate\Http\Request;
use App\Models\TrabajadorHorario;
use App\Models\Cita;
use App\Models\Mascota;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
class MascotaService{
    public function __construct()
    {
        // throw new \Exception('Not implemented');
    }

    public function createCita(Mascota $mascota,Request $request){
        if(!$mascota->raza || $mascota->raza->visibilidad!='visible'){
            throw new CitaException('ya no se reciben mas animales de este tipo, contacte al administrador');
        }
        $disponibilidad = Cita::where('horario_trabajador_id',$request->horario_trabajador_id)->where('fecha',$request->fecha)->whereIn('estado', ['agendada', 'en_proceso'])->exists();
        if($disponibilidad){
             throw new CitaException('este trabajador ya tiene una cita agendada a esa hora y a esa fecha');
        }

        $trabajador = TrabajadorHorario::findOrFail($request->horario_trabajador_id);   
        $user = $request->user();
        $now = now();
        $fecha = Carbon::parse($request->fecha.' '.$trabajador->horario->inicio_hora);

        if($trabajador->asignado =='desasignado' ){
            throw new CitaException('El trabajador no esta disponible a esa hora');
        }

        if($user->hasRol('cliente')){
            $citas = Cita::where('mascota_id',$request->mascota_id)->where('fecha',$request->fecha)->whereNotIn('estado',['cancelada','realizada'])->first();
            if($citas){
                throw new CitaException('solo se puede reservar una cita al dia por mascota, contacte a la veterinaria para mas reservaciones');
            }

            if(!$fecha->greaterThan($now->copy()->addHour())){
            throw new CitaException('Solo se puede reservar con al menos una hora de anticipacion');
            }

            if($mascota->cliente_id !== $user->cliente->id){
            throw new CitaException('solo puedes agendar cita a mascotas que te pertenencen');
            }  //Cita::create($request->validated());

        }

        if ($user->hasRol('trabajador')) {

            if(!$fecha->greaterThan($now)){
                throw new CitaException('la reserva debe ser en una hora valida y dia valido');
            }

            if( $user->trabajador->id !== $trabajador->trabajador_id){
                throw new CitaException('No puedes usar un horario que no te pertenece');
            }
          //   return Cita::create($request->validated());
   
        }

        if($user->hasRol('administrador')){
            
            if(!$fecha->greaterThan($now)){
                throw new CitaException('la reserva debe ser en una hora valida y dia valido');
            }
         //    return Cita::create($request->validated());
        }
        return $this->CitaProcedure($request);   
    }

    public function CitaProcedure(Request $request){
        // throw new \Exception('Not implemented');
        try{
             $cita =  DB::Select('CALL create_cita(?,?,?,?,?)', [
            $request->fecha,
            $request->tipo,
            $request->descripcion,
            $request->mascota_id,
            $request->horario_trabajador_id
        ]);
          $id = $cita[0]->id ?? throw new CitaException('No se pudo crear la cita');
          return Cita::with(['mascota','horarioTrabajador'])->findOrFail($id);
        }catch(\Throwable $e){
            throw new CitaException('Error al crear la cita: '.$e->getMessage());
        }
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $query = Mascota::with(['raza.animal', 'cliente.user']);

        if ($user->hasRol('cliente')) {
            $query->where('cliente_id', $user->cliente->id);
        }

        // Filters
        $query->when($request->visibilidad, function ($q, $v) {
            $q->where('visibilidad', $v);
        });
        $query->when($request->cliente, function ($q, $c) {
            $q->whereHas('cliente.user', function ($u) use ($c) {
                $u->where('nombre', 'like', '%' . $c . '%');
            });
        });
        $query->when($request->raza, function ($q, $r) {
            $q->whereHas('raza', function ($rz) use ($r) {
                $rz->where('nombre', 'like', '%' . $r . '%');
            });
        });
        $query->when($request->animal, function ($q, $a) {
            $q->whereHas('raza.animal', function ($an) use ($a) {
                $an->where('nombre', 'like', '%' . $a . '%');
            });
        });

        return $query->orderBy('updated_at', 'desc')->paginate(15);
    }
}

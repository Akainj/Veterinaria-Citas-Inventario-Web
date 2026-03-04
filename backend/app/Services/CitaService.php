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

    public function createCita($data)
    {
        // Lógica para crear una cita
        // Validar datos, guardar en la base de datos, etc.
        return "Cita creada con éxito";
    }

    public function getCita($id)
    {
        // Lógica para obtener una cita por su ID
        return "Detalles de la cita con ID: $id";
    }
    public function deleteCita($id)
    {
        // Lógica para eliminar una cita por su ID
        return "Cita con ID: $id eliminada con éxito";
    }

    public function updateCita(Cita $cita,Request $request)
    {
        $disponibilidad = Cita::where('horario_trabajador_id',$request->horario_trabajador_id)->where('fecha',$request->fecha)->where('id','!=',$cita->id)->exists();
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
            throw new CitaException('El plazo para cancelar la cita a caducado, contacte con el trabajador');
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
}
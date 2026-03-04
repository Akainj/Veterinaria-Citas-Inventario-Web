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

        if(($user->hasRol('cliente'))){
            return true;
        }
        if($user->hasRol('trabajador') || $user->hasRol('administrador')){
            return true;
        }
        throw new AuthorizationException('El usuario no tiene permisos para ejecutar esta accion',404);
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

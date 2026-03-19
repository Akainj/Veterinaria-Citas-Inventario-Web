<?php

namespace App\Policies;

use App\Models\Raza;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Access\Response;

class RazaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        //logger('Roles usuario:', [$user->rol]);
        if($user->hasRol('administrador') || $user->hasRol('trabajador')){
            return true;
        }
        throw new AuthorizationException('El usuario no tiene permisos');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Raza $raza): bool
    {
        if($user->hasRol('administrador') || $user->hasRol('trabajador')){
            return true;
        }
        throw new AuthorizationException('El usuario no tiene permisos para ver una raza');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {   
        if($user->hasRol('administrador')){
            return true;
        }
        throw new AuthorizationException('El usuario no tiene permisos para crear una raza');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Raza $raza): bool
    {
        if($user->hasRol('administrador')){
            return true;
        }
        throw new AuthorizationException('El usuario no tiene permisos para crear una raza');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Raza $raza): bool
    {
        if($user->hasRol('administrador')){
            return true;
        }
        throw new AuthorizationException('El usuario no tiene permisos para crear una raza');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Raza $raza): bool
    {
        if($user->hasRol('administrador')){
            return true;
        }
        throw new AuthorizationException('El usuario no tiene permisos para crear una raza');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Raza $raza): bool
    {
        return false;
    }

    public function state(User $user, Raza $raza): bool
    {
        if($user->hasRol('administrador')){
            return true;
        }
        throw new AuthorizationException('El usuario no tiene permisos para crear una raza');
    }
}

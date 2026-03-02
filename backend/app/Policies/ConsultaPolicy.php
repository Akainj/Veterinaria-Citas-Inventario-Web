<?php

namespace App\Policies;

use App\Models\Consulta;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use App\Models\Cita;
class ConsultaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Consulta $consulta): bool
    {
        return $consulta->cita->estado === 'en_proceso';
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user,  $citaId): bool
    {
        $cita = Cita::find($citaId);
        return $cita && $cita->estado === 'en_proceso';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Consulta $consulta): bool
    {
        return $consulta->cita->estado === 'en_proceso';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Consulta $consulta): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Consulta $consulta): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Consulta $consulta): bool
    {
        return false;
    }
}

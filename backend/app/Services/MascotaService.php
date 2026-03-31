<?php

namespace App\Services;

use App\Models\Mascota;
use Illuminate\Http\Request;
use App\Exceptions\MascotaException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class MascotaService
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Mascota::with(['raza.animal', 'cliente.user']);

        if ($user->hasRol('cliente')) {
            $query->where('cliente_id', $user->cliente->id);
        }

        if ($user->hasRol('trabajador')) {
            $query->whereHas('cliente', function ($q) use ($user) {
                $q->whereHas('citas.horarioTrabajador', function ($q2) use ($user) {
                    $q2->where('trabajador_id', $user->trabajador->id);
                });
            });
        }


        if (!$user->hasRol('cliente') && !$user->hasRol('trabajador') && !$user->hasRol('administrador')) {
            throw new HttpException(403, 'No tienes permisos para ver mascotas');
        }

        return $query->paginate(15);
    }

    public function search(Request $request)
    {
        $user = $request->user();

        $query = Mascota::with(['raza.animal', 'cliente.user']);

        $query->when($request->nombre, function ($q) use ($request) {
            $q->where('nombre', 'like', '%' . $request->nombre . '%');
        });

        $query->when($request->raza, function ($q) use ($request) {
            $q->whereHas('raza', function ($r) use ($request) {
                $r->where('nombre', 'like', '%' . $request->raza . '%');
            });
        });

        $query->when($request->animal, function ($q) use ($request) {
            $q->whereHas('raza.animal', function ($a) use ($request) {
                $a->where('nombre', 'like', '%' . $request->animal . '%');
            });
        });

        if ($user->hasRol('cliente')) {
            $query->where('cliente_id', $user->cliente->id);
        }

        if ($user->hasRol('trabajador')) {
            $query->whereHas('cliente', function ($q) use ($user) {
                $q->whereHas('citas.horarioTrabajador', function ($q2) use ($user) {
                    $q2->where('trabajador_id', $user->trabajador->id);
                });
            });
        }


        return $query->paginate(15);
    }

    public function store(array $data, $user)
    {
        if (!$user->hasRol('administrador') && !$user->hasRol('trabajador') && !$user->hasRol('cliente')) {
            throw new HttpException(403, 'No tienes permisos para crear mascotas');
        }

        if ($user->hasRol('cliente')) {
            if (!$user->cliente) {
                throw new HttpException(422, 'El usuario tiene rol cliente pero no tiene un perfil de cliente creado.');
            }
            $data['cliente_id'] = $user->cliente->id;
        }

        if (!isset($data['cliente_id'])) {
            throw new HttpException(422, 'Debes seleccionar un cliente para registrar la mascota.');
        }

        unset($data['animal_id']);

        return Mascota::create($data);
    }

    public function update(Mascota $mascota, array $data, $user)
    {
        if ($user->hasRol('cliente')) {
            if ($mascota->cliente_id !== $user->cliente->id) {
                throw new HttpException(403, 'No puedes modificar esta mascota');
            }

            $data['cliente_id'] = $user->cliente->id;
        }

        if (
            !$user->hasRol('administrador') &&
            !$user->hasRol('trabajador') &&
            !$user->hasRol('cliente')
        ) {
            throw new HttpException(403, 'No tienes permisos para actualizar mascotas');
        }

        $mascota->update($data);

        return $mascota;
    }
    public function delete(Mascota $mascota)
    {
        $mascota->delete();
        return true;
    }
}
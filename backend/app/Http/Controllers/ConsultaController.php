<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Http\Resources\ConsultaResource;
use App\Http\Requests\ConsultaRequest;
use App\Traits\ApiResponse;
use App\Policies\ConsultaPolicy;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ConsultaController extends Controller
{
    use ApiResponse, AuthorizesRequests;

    protected $policies = [
        Consulta::class => ConsultaPolicy::class
    ];

    public function index()
    {
        $consultas = Consulta::with('cita')->get();
        return $this->Respuesta(
            ConsultaResource::collection($consultas), 
            'Consultas obtenidas',
             200);
    }

    public function store(ConsultaRequest $request)
    {
        $this->authorize('create', [Consulta::class, $request->cita_id]);

        $consulta = Consulta::create($request->validated());
        return $this->Respuesta(
            new ConsultaResource($consulta), 
            'Consulta creada correctamente',
             201);
    }

    public function show($id)
    {
        $consulta = Consulta::find($id);
        if (!$consulta) {
            return $this->Respuesta(
                null, 
                'Consulta no encontrada', 
                404);
        }
        return $this->Respuesta(
            new ConsultaResource($consulta), 
            'Consulta obtenida correctamente',
             200, 
             null);
    }

    public function update(ConsultaRequest $request, $id)
    {
        $consulta = Consulta::find($id);
        if (!$consulta) {
            return $this->Respuesta(
                null, 
                'Consulta no encontrada',
                 404, 
                 null);
        }

        $this->authorize('update', $consulta);

        
        $consulta->update($request->validated());
        return $this->Respuesta(
            new ConsultaResource($consulta), 
            'Consulta actualizada correctamente',
             200, 
             null);
    }

    public function destroy($id)
    {
        return $this->Respuesta(null, 
        'Eliminar consultas no permitido',
         403, 
         null);
    }

    public function obtenerPorCita($citaId)
    {
        $consulta = Consulta::where('cita_id', $citaId)->first();
        if (!$consulta) {
            return $this->Respuesta(
                null, 
                'Consulta no encontrada para esta cita', 
                404, 
                null);
        }
        return $this->Respuesta(
            new ConsultaResource($consulta), 
            'Consulta obtenida correctamente', 
            200, 
            null);
    }


}


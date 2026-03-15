<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Http\Resources\ConsultaResource;
use App\Http\Requests\ConsultaRequest;
use App\Traits\ApiResponse;
use App\Policies\ConsultaPolicy;
use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;

class ConsultaController extends Controller
{
    use ApiResponse, AuthorizesRequests;

    protected $policies = [
        Consulta::class => ConsultaPolicy::class
    ];

    public function index()
    {

        try {
            $this->authorize('viewAny', Consulta::class);

            $consultas = Consulta::with('cita')->get();
            return $this->Respuesta(
                ConsultaResource::collection($consultas),
                'Consultas obtenidas',
                200
            );
        } catch (Exception $e) {
            return $this->Respuesta(
                null,
                null,
                403,
                $e->getMessage()
            );
        }
    }

    public function store(ConsultaRequest $request)
    {
        DB::beginTransaction();
        try {
            $this->authorize('create', Consulta::class);

            $datos = $request->validated();

            $consulta = Consulta::create([
                'pre_diagnostico' => $datos['pre_diagnostico'] ?? null,
                'descripcion_consulta' => $datos['descripcion_consulta'],
                'indicaciones' => $datos['indicaciones'] ?? null,
                'cita_id' => $datos['cita_id'],
                'total_servicios' => $datos['total_servicios'] ?? 0,
                'total_producto' => $datos['total_producto'] ?? 0,
                'total' => $datos['total'] ?? 0
            ]);

            foreach($datos['servicios'] as $servicio){
                $consultaServicio = $consulta->consultaServicios()->create([
                    'servicio_id' => $servicio['servicio_id'],
                    'total' => $servicio['total'] ?? 0
                ]);

                if(!empty($servicio['productos'])){
                    foreach($servicio['productos'] as $producto){
                        $consultaServicio->productos()->attach(
                            $producto['producto_id'],
                            [
                                'cantidad_usada' => $producto['cantidad'],
                            ]
                        );
                    }
                }
            }
            DB::commit();   

            $consulta->load(
                'consultaServicios.productos',
                'consultaServicios.servicio'
            );

            return $this->Respuesta(
                new ConsultaResource($consulta),
                'Consulta creada correctamente',
                201
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            return $this->Respuesta(
                null,
                'Error al crear la consulta',
                403,
                $e->getMessage()
            );
        }
    }

    public function show($id)
    {
        $consulta = Consulta::find($id);
        if (!$consulta) {
            return $this->Respuesta(
                null,
                'Consulta no encontrada',
                404
            );
        }

        try {
            $this->authorize('view', $consulta);
        } catch (Exception $e) {
            return $this->Respuesta(
                null,
                null,
                403,
                $e->getMessage()
            );
        }

        return $this->Respuesta(
            new ConsultaResource($consulta),
            'Consulta obtenida correctamente',
            200,
            null
        );
    }

    public function update(ConsultaRequest $request, $id)
    {
        $consulta = Consulta::find($id);
        if (!$consulta) {
            return $this->Respuesta(
                null,
                'Consulta no encontrada',
                404,
                null
            );
        }

        try {
            $this->authorize('update', $consulta);


            $consulta->update($request->validated());
            return $this->Respuesta(
                new ConsultaResource($consulta),
                'Consulta actualizada correctamente',
                200,
                null
            );
        } catch (Exception $e) {
            return $this->Respuesta(
                null,
                'Error al actualizar la consulta',
                500,
                $e->getMessage()
            );
        }

    }

    public function destroy($id)
    {
        return $this->Respuesta(
            null,
            'Eliminar consultas no permitido',
            403,
            null
        );
    }

    public function obtenerPorCita($citaId)
    {

        try {
            $this->authorize('viewAny', Consulta::class);

            $consulta = Consulta::where('cita_id', $citaId)->first();
            if (!$consulta) {
                return $this->Respuesta(
                    null,
                    'Consulta no encontrada para esta cita',
                    404,
                    null
                );
            }
            return $this->Respuesta(
                new ConsultaResource($consulta),
                'Consulta obtenida correctamente',
                200,
                null
            );
        } catch (Exception $e) {
            return $this->Respuesta(
                null,
                'Error al obtener la consulta',
                403,
                $e->getMessage()
            );
        }

    }


}


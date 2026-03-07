<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consulta;
use App\Models\ConsultaServicioProductos;
use App\Http\Requests\ConsultaProductoRequest;
use App\Traits\ApiResponse;
use App\Policies\ConsultaPolicy;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Exception;

class ConsultaProductoController extends Controller
{
    use ApiResponse, AuthorizesRequests;

    protected $policies = [
        Consulta::class => ConsultaPolicy::class
    ];

    public function index($citaId, $consultaId)
    {
        try {
            $consulta = Consulta::where('id', $consultaId)
                ->where('cita_id', $citaId)
                ->first();

            if (!$consulta) {
                return $this->Respuesta(
                    null,
                    'Consulta no encontrada para esta cita',
                    404
                );
            }

            $this->authorize('view', $consulta);

            $consultaServicioProductos = ConsultaServicioProductos::whereHas('consulta_servicio', function ($query) use ($consultaId) {
                $query->where('consulta_id', $consultaId);
            })->with('producto')->get();

            return $this->Respuesta(
                $consultaServicioProductos,
                'ConsultaServicioProductos obtenidos correctamente',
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

    public function store(ConsultaProductoRequest $request, $citaId, $consultaId)
    {
        try {
            $consulta = Consulta::where('id', $consultaId)
                ->where('cita_id', $citaId)
                ->first();

            if (!$consulta) {
                return $this->Respuesta(
                    null,
                    'Consulta no encontrada para esta cita',
                    404
                );
            }

            // Autorización
            $this->authorize('create', $consulta);

            // Crear el producto en la consulta
            $consultaServicioProductos = ConsultaServicioProductos::create($request->validated());

            return $this->Respuesta(
                $consultaServicioProductos,
                'Producto agregado correctamente a la consulta',
                201
            );
        } catch (Exception $e) {
            return $this->Respuesta(
                null,
                'Error al agregar el producto',
                403,
                $e->getMessage()
            );
        }
    }

    public function update(ConsultaProductoRequest $request, $citaId, $consultaId, $productoId)
    {
        try {
            $consulta = Consulta::where('id', $consultaId)
                ->where('cita_id', $citaId)
                ->first();

            if (!$consulta) {
                return $this->Respuesta(
                    null,
                    'Consulta no encontrada para esta cita',
                    404
                );
            }

            $this->authorize('update', $consulta);

            $consultaServicioProductos = ConsultaServicioProductos::whereHas('consulta_servicio', function ($query) use ($consultaId) {
                $query->where('consulta_id', $consultaId);
            })->where('id', $productoId)->first();

            if (!$consultaServicioProductos) {
                return $this->Respuesta(
                    null,
                    'Producto no encontrado en esta consulta',
                    404
                );
            }

            $consultaServicioProductos->update($request->validated());

            return $this->Respuesta(
                $consultaServicioProductos,
                'Producto actualizado correctamente',
                200
            );
        } catch (Exception $e) {
            return $this->Respuesta(
                null,
                'Error al actualizar el producto',
                403,
                $e->getMessage()
            );
        }
    }

    public function destroy($citaId, $consultaId, $productoId)
    {
        try {

            $consulta = Consulta::where('id', $consultaId)
                ->where('cita_id', $citaId)
                ->first();

            if (!$consulta) {
                return $this->Respuesta(
                    null,
                    'Consulta no encontrada para esta cita',
                    404
                );
            }

            $this->authorize('update', $consulta);

            $consultaServicioProductos = ConsultaServicioProductos::whereHas('consulta_servicio', function ($query) use ($consultaId) {
                $query->where('consulta_id', $consultaId);
            })->where('id', $productoId)->first();

            if (!$consultaServicioProductos) {
                return $this->Respuesta(
                    null,
                    'Producto no encontrado en esta consulta',
                    404
                );
            }

            $consultaServicioProductos->delete();

            return $this->Respuesta(
                null,
                'Producto eliminado correctamente',
                200
            );
        } catch (Exception $e) {
            return $this->Respuesta(
                null,
                'Error al eliminar el producto',
                403,
                $e->getMessage()
            );
        }
    }
}


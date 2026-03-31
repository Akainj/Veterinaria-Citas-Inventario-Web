<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mascota;
use App\Models\Raza;
use App\Traits\ApiResponse;
use App\Http\Requests\MascotaRequest;
use App\Http\Requests\CreateClienteRequest;
use Illuminate\Facades\DB;
use App\Http\Resources\MascotaResource;
use App\Models\Cliente;
use App\Services\MascotaService;

class MascotaController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    /*
    public function index_razas() {
        $razas = Raza::all();
        return response()->json($razas);
    }
    */
    public function index(Request $request)
    {
        $service = new MascotaService();
        $mascotas = $service->index($request);
        return $this->respuesta($mascotas, '15 mascotas', 200);
    }

    public function fullIndex(){
        $user = auth()->user();
        $this->authorize('viewVisibles', Mascota::class);
        if($user->hasRol('cliente')) {
            $mascotas = Mascota::with(['raza'])
            ->where('cliente_id', $user->cliente->id)
            ->where('visibilidad', 'visible')
            ->get();
            return $this->Respuesta($mascotas, 'mascotas obtenidas correctamente', 200);
        }

        $mascotas = Mascota::with(['raza.animal', 'cliente.user'])
        ->where('visibilidad', 'visible')
        ->get();
        return $this->respuesta($mascotas, 'mascotas obtenidas correctamente', 200);
    }

    public function indexVisibles()
    {
        
        $user = auth()->user();
        $this->authorize('viewVisibles', Mascota::class);
        if($user->hasRol('cliente')) {
            $mascotas = Mascota::with(['raza'])
            ->where('cliente_id', $user->cliente->id)
            ->where('visibilidad', 'visible')
            ->paginate(15);
            return $this->Respuesta($mascotas, '15 mascotas', 200);
        }

        $mascotas = Mascota::with(['raza.animal', 'cliente.user'])
        ->where('visibilidad', 'visible')
        ->paginate(15);
        return $this->respuesta($mascotas, '15 mascotas', 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MascotaRequest $request)
    {
        /*
        $user = auth()->user();
        $clienteDestino = Cliente::findOrFail($request->cliente_id);
        $mascota = $request->validated();
        $this->authorize('create', [Mascota::class, $clienteDestino]);
        if($user->hasRol('cliente')) {
            $mascota['cliente_id'] = $user->cliente->id;
        }
        $mascota = Mascota::create($mascota);
        return response()->json(new MascotaResource($mascota), 201);
        */

        $mascota = Mascota::create($request->validated());
        return $this->Respuesta($mascota->load(['raza.animal', 'cliente.user']), null, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        /*
        $mascota = Mascota::with(['raza', 'cliente'])->findOrFail($id);
        $this->authorize('view', $mascota);
        return response()->json($mascota, 200);
        */

        $mascota = Mascota::with(['raza.animal', 'cliente.user'])->findOrFail($id);
        return $this->Respuesta($mascota);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MascotaRequest $request, string $id)
    {
        /*
        $mascota = Mascota::findOrFail($id);
        $this->authorize('update', $mascota);
        $data = $request->validated();
        $mascota->update($data);
        return response()->json(new MascotaResource($mascota), 200);
        */

        $mascota = Mascota::findOrFail($id);
        $mascota->update($request->validated());
        return $this->Respuesta($mascota->load(['raza.animal', 'cliente.user']),
         'Mascota actualizada correctamente',
          200);
    }

    public function cambiarEstado(string $id)
    {
        /*
        $mascota = Mascota::findOrFail($id);
        $this->authorize('switchState', [Mascota::class, $mascota]);
        $mascota->visibilidad = $mascota->visibilidad === 'visible' ? 'invisible' : 'visible';
        $mascota->save();
        return response()->json(new MascotaResource($mascota), 200);
        */

        $mascota = Mascota::findOrFail($id);
        $mascota->visibilidad = $mascota->visibilidad === 'visible' ? 'invisible' : 'visible';
        $mascota->save();
        return $this->Respuesta($mascota->load(['raza.animal', 'cliente.user']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        /*
        $mascota = Mascota::findOrFail($id);
        $this->authorize('delete', $mascota);
        $mascota->delete();
        return response()->json(null, 204);
        */

        $mascota = Mascota::findOrFail($id);
        $mascota->delete();
        return $this->respuesta($mascota, 'Mascota eliminada corectamente', 204);
    }

    public function search(Request $request, MascotaService $service)
    {
        return $this->respuesta($service->index($request), 'mascotas encontradas', 200);
    }
}

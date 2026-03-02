<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mascota;
use App\Models\Raza;
use App\Http\Requests\MascotaRequest;
use Illuminate\Facades\DB;
use App\Http\Resources\MascotaResource;

class MascotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    /*
    public function index_razas() {
        $razas = Raza::all();
        return response()->json($razas);
    }
    */
    public function index()
    {
        $mascotas = Mascota::with(['raza', 'cliente'])->get();
        $mascotasResource = MascotaResource::collection($mascotas);
        return response()->json($mascotasResource);
    }

    public function indexVisibles() {
        $mascotas = Mascota::with(['raza', 'cliente'])->where('visibilidad', 'visible')->get();
        $mascotasResource = MascotaResource::collection($mascotas);
        return response()->json($mascotasResource);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MascotaRequest $request)
    {
        $mascota = $request->validated();
        $mascota = Mascota::create($mascota);
        return response()->json(new MascotaResource($mascota), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mascota = Mascota::with(['raza', 'cliente'])->findOrFail($id);
        return response()->json(new MascotaResource($mascota));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MascotaRequest $request, string $id)
    {
        $mascota = Mascota::findOrFail($id);
        $data = $request->validated();
        $mascota->update($data);
        return response()->json(new MascotaResource($mascota), 200);
    }

    public function cambiarEstado(string $id) {
        $mascota = Mascota::findOrFail($id);
        $mascota->visibilidad = $mascota->visibilidad === 'visible' ? 'invisible' : 'visible';
        $mascota->save();
        return response()->json(new MascotaResource($mascota), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mascota = Mascota::findOrFail($id);
        $mascota->delete();
        return response()->json(null, 204);
    }
}

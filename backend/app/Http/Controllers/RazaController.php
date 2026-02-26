<?php

namespace App\Http\Controllers;

use App\Http\Requests\RazaRequest;
use App\Models\Raza;
use App\Traits\ApiResponse;

class RazaController extends Controller
{
    use ApiResponse;
    public function index()
    {
        $razas = Raza::all();
        return $this->respuesta(
            $razas,
            'Razas obtenidas correctamente',
            200
        );
    }

    public function store(RazaRequest $request)
    {
        $raza = Raza::create($request->validated());
        return $this->respuesta(
            $raza,
            'Raza creada correctamente',
            201
        );
    }

    public function show($id)
    {
        $raza = Raza::findOrFail($id);
        return $this->Respuesta($raza, 
        'Raza obtenida correctamente', 
        200
        );
    }

    public function update(RazaRequest $request, $id)
    {
        $raza = Raza::findOrFail($id);
        $raza->update($request->validated());

        return $this->Respuesta(
            $raza,
            'Raza actualizada correctamente',
            200
        );
    }

    public function destroy($id)
    {
        $raza = Raza::findOrFail($id);
        $raza->delete();
        return $this->Respuesta(
            $raza,
            'Raza eliminada correctamente',
            200
        );
    }
    
    public function cambiarEstado($id){
        $raza = Raza::find($id);
        $raza->visibilidad = !$raza->visibilidad;
        $raza->save();
        return $this->Respuesta(
            $raza,
            'Visibilidad cambiada correctamente',
            200
        );
    }
}
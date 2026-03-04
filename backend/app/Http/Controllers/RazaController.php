<?php

namespace App\Http\Controllers;

use App\Http\Requests\RazaRequest;
use App\Models\Raza;
use App\Traits\ApiResponse;
use App\Models\Animales;
use Illuminate\Http\Request;
use App\Http\Resources\RazaResource;
use PhpParser\Node\Stmt\TryCatch;

class RazaController extends Controller
{
    use ApiResponse;
    public function index(Request $request)
    {
        $query = Raza::with('animal')
        ->whereIn('visibilidad', ['visible', 'invisible']);

        $orden = $request->input('filtro');

        switch($orden){
            case 'animal':
                $query->orderBy(
                    Animales::select('nombre')
                    ->whereColumn('razas.animal_id', 'animal.id')
                    ->limit(1),
                    'asc'
                );
                break;
            case 'visible':
                $query->where('visibilidad','=', 'visible');
                break;

            case 'invisible':
                $query->where('visibilidad','=', 'invisible');
                break;

            default:
                $query->orderBy('id', 'asc');
                break;
        }

        $razas = $query->paginate(15)->withQueryString();
        return $this->respuesta(
            RazaResource::collection($razas),
            'Razas obtenidas correctamente',
            200
        );
    }

    public function store(RazaRequest $request)
    {
        $raza = Raza::create($request->validated());
        return $this->respuesta(
            new RazaResource($raza),
            'Raza creada correctamente',
            201
        );
    }

    public function show($id)
    {
        $raza = Raza::findOrFail($id);
        return $this->Respuesta(
            new RazaResource($raza), 
        'Raza obtenida correctamente', 
        200
        );
    }

    public function update(RazaRequest $request, $id)
    {
        $raza = Raza::findOrFail($id);
        $raza->update($request->validated());

        return $this->Respuesta(
            new RazaResource($raza),
            'Raza actualizada correctamente',
            200
        );
    }

    public function destroy($id)
    {
        $raza = Raza::findOrFail($id);
        $raza->delete();
        
        return $this->Respuesta(
            new RazaResource($raza),
            "Raza eliminada correctamente",
            200
        );
    }
    
    public function cambiarEstado($id){
        $raza = Raza::findOrFail($id);
        $raza->visibilidad = $raza->visibilidad === 'visible'? 'invisible' : 'visible';
        $raza->save();
        return $this->Respuesta(
            new RazaResource($raza),
            'Visibilidad cambiada correctamente',
            200
        );
    }
}
<?php
// TODO
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\clienteUpdateRequest;
use App\Models\Cliente;

class ClienteController extends Controller
{

    //editar direcion
     public function update(UserUpdateRequest $request, $id)
     {
         $cliente = Cliente::where('deleted_at','=',null) ->find($id);
         if(!$cliente){
            return $this->Respuesta(null,'Cliente no encontrado',404,null);
        }
        $cliente->update($request->validated());
        return $this->Respuesta($cliente,'Cliente actualizado correctamente',200,null);
     }
}
 
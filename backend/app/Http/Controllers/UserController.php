<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Cliente;
use App\Http\Requests\UserUpdateRequest;
use App\Traits\ApiResponse;
class UserController extends Controller
{
    use ApiResponse;
    //editar persona
    public function update(UserUpdateRequest $request, $id)
    {
        $user = User::where('deleted_at','=',null) ->find($id);
         if(!$user){
            return $this->Respuesta(null,'User no encontrado',404,null);
        }
        $user->update($request->validated());
        return $this->Respuesta($user,'User actualizado correctamente',200,null);
    }
    //soft delete
    public function destroy($id)
    { 
        $user = User::where('deleted_at','=',null) ->find($id);
      if(!$user){
            return $this->Respuesta(null,'User no encontrado',404,null);
        }
       $user->delete();
        return $this->Respuesta($user,'User eliminado correctamente',200,null);
    }

    public function indexClientes() {
        /*
        $users = User::all();
        return response()->json($users);
        */
        $clientes = Cliente::whereHas('user', function($query) {
            $query->where('rol_id', 1);
        })->with('user')->get();
        
        return $this->Respuesta($clientes, 'Clientes obtenidos', 200);
    }
}

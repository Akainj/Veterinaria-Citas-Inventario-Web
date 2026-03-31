<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Cliente;
use App\Http\Requests\UserUpdateRequest;
use App\Traits\ApiResponse;
use PhpParser\Node\Stmt\TryCatch;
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
        })->with('user')->paginate(15);
        
        return $this->Respuesta(
            [
                'data' => $clientes->items(),
                'paginacion' => [
                    'current_page' => $clientes->currentPage(),
                    'last_page' => $clientes->lastPage(),
                    'per_page' => $clientes->perPage(),
                    'total' => $clientes->total(),
                ],
            ],
            'Clientes obtenidos correctamente',
            200, 
        );
    }

    public function fullClientes() {
    try {
        $clientes = Cliente::whereHas('user', function($query) {
            $query->where('estado', 'registrado');
        })->with('user')->get();
        
        return $this->Respuesta($clientes, 'Clientes registrados obtenidos correctamente', 200, null);
    } catch (Exception $e) {
        return $this->Respuesta(null, 'Error al obtener clientes: ' . $e->getMessage(), 500, null);
    }
}
}

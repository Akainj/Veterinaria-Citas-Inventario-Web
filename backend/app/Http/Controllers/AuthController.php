<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\LoginRequest;
class AuthController extends Controller
{
    use ApiResponse;

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return $this->Respuesta(null, 'Sesión cerrada correctamente', 200);
    }

    public function login(LoginRequest $request)
    {
        $user = User::where('email','=',$request->email)->orwhere('phone','=',$request->telefono)->first();
        if(!$user || !Hash::check($request->password, $user->password)){
            return $this->Respuesta(null,'el usuario o la contraseña son incorrectos',400,'not user found');
        }

        return $this->Respuesta([
            'token'=>$user->createToken('token')->plainTextToken
        ],'el usuario fue encontrado',200,null);
    }
}

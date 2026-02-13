<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Traits\ApiResponse;

class AuthController extends Controller
{
    use ApiResponse;

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return $this->Respuesta(null, 'Sesión cerrada correctamente', 200);
    }
}

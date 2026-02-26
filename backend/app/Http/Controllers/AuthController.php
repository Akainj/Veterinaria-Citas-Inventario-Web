<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateClienteRequest;
use App\Http\Requests\CreateTrabajadorRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\DB;
class AuthController extends Controller
{
    use ApiResponse;

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return $this->Respuesta(null, 'Sesión cerrada correctamente', 200);
    }

    public function login(LoginRequest $request)
    {
        $user = User::where('email','=',$request->email)->orwhere('telefono','=',$request->telefono)->first();
        if(!$user || !Hash::check($request->password, $user->password)){
            return $this->Respuesta(null,'el usuario o la contraseña son incorrectos',400,'not user found');
        }
        /*if(!$user->email_verified_at){
            return $this->Respuesta(null,'El correo no ha sido verificado',400,'user not verified');
        }*/
        return $this->Respuesta([
            'token'=>$user->createToken('token')->plainTextToken
        ],'el usuario fue encontrado',200,null);
    }

    public function CreateUserIRL(CreateClienteRequest $request)
    {
        $data = DB::transaction(function () use ($request) {
            $user = User::create([
                'nombre'=>$request->nombre,
                'telefono'=>$request->telefono,
                'password'=>$request->password,
                'email'=>$request->email,
                'rol_id'=>'1',
                'estado'=>'pendiente',
            ]);   
        $user->cliente()->create([
                'municipio'=>$request->municipio,
                'colonia'=>$request->colonia,
                'codigo_postal'=>$request->codigo_postal,
                'calle'=>$request->calle,
                'numero_exterior'=>$request->numero_exterior,
            ]); 
        return [
             'usuario'=>$user,
             'cliente'=>$user->cliente
            ];
        });
        return $this->Respuesta([
            'usuario'=>$data['usuario'],
            'cliente'=>$data['cliente']
        ],'usuario creado',200,null);
    }

    public function CreateUserDigital(CreateClienteRequest $request)
    {
        $request->validate(['password'=>'required|min:8'],['password.required'=>'La contraseña es obligatoria','password.min'=>'la contraseña debe de tener al menos 8 caracteres']);
        $data = DB::transaction(function() use ($request){
        $user = User::create([
            'nombre'=>$request->nombre,
            'telefono'=>$request->telefono,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'rol_id'=>'1',
            'estado'=>'pendiente',
        ]);   
        $user->cliente()->create([
            'municipio'=>$request->municipio,
            'colonia'=>$request->colonia,
            'codigo_postal'=>$request->codigo_postal,
            'calle'=>$request->calle,
            'numero_exterior'=>$request->numero_exterior,
        ]);
        return [
            'usuario'=>$user,
            'cliente'=>$user->cliente
        ];
        });
    
        return $this->Respuesta([
            'usuario'=>$data['usuario'],
            'cliente'=>$data['cliente']
        ],'usuario creado',200,null);
    }

    public function CreateTrabajador(CreateTrabajadorRequest $request)
    {
       $data = DB::transaction(function() use ($request){
         $user = User::create([
        'nombre'=>$request->nombre,
        'telefono'=>$request->telefono,
        'email'=>$request->email,
        'password'=>$request->password, //nota esto lo deberia de quitar
        'rol_id'=>'2',
        'estado'=>'pendiente',
        ]);
        $trabajador = $user->trabajador()->create();  
        $trabajador->horarios()->attach($request->horarios);
        return[
        'usuario'=>$user
        ];
        });
    
        return $this->Respuesta([
        'usuario' => $data['usuario']->load('trabajador.horarios')
        ]); 
    }
    
}

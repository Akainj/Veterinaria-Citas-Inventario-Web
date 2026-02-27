<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ProductoRequest;
use App\Models\Productos;
class ProductoController extends Controller
{
    public function index(){
        $productos = Productos::where('visibilidad','!=','removido')->paginate(15);
        return response()->json(['data'=>$productos,'message'=>'15 productos'],200);
    }

    public function search(){

    }

    public function store(ProductoRequest $request){
        $producto = Productos::create($request->validated());
        return response()->json(['data'=>$producto,'message'=>'Producto creado correctamente'],201);
    }

    public function update(ProductoRequest $request,$id){
        $producto = Productos::where('visibilidad','!=','removido')->find($id);
        if(!$producto){
            return response()->json(['data'=>null,'message'=>'Producto no encontrado'],404);
        }
        $producto->update($request->validated());
        return response()->json(['data'=>$producto,'message'=>'Producto actualizado correctamente'],200);
    }
}

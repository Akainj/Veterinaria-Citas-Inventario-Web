<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Servicios;
use Illuminate\Support\Facades\Log;

class ServiciosController extends Controller
{
    public function index(Request $request)
    {
       $tipo = $request->input('tipo');
       $direccion = $request->input('direccion', 'asc');
       $servicio = Servicios::where('visibilidad',$tipo)
         ->orderby($tipo,$direccion)
         ->select('id','tipo','nombre','visibilidad')
         ->get();

         return response()->json([
            'response'=>true,
            'message'=>'Servicios mostrados correctamente',
            'data'=>$servicio
          ],200);
    }

    //Crea un nuevo servicio en la base de datos
    public function store(Request $request)
    {
        $validate = $request->validate([
            'tipo'   => 'required|string',
            'nombre' => 'required|string'
        ]);

        try
        {
          $servicio = new Servicios;
          $servicio ->tipo=$validate['tipo'];
          $servicio ->nombre=$validate['nombre'];
          $servicio ->visibilidad='visible';
          $servicio->save();

          return response()->json([
            'response'=>true,
            'message'=>'Servicio Creado Correctamente',
            'data'=>$servicio
          ],201);

        }catch (\Exception $e)
        {
          Log::error("Error al crear Servicio: " . $e->getMessage());
          return response()->json([
            'response'=>false,
            'messaje'=>'Error al crear al servico'
          ],500);
        }
    }

    //Actualiza un servicio existente.
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
           'nombre'   => 'required|string',
            'tipo' => 'required|string'
        ]);

         try{
          $servicio = Servicios::findOrFail($id);
          $servicio ->tipo=$validated['tipo'];
          $servicio ->nombre=$validated['nombre'];
          $servicio->save();

          return response()->json([
            'res'     => true,
            'message' => 'Servicio actualizado correctamente',
            'data'    => $servicio
        ], 200);

         }catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        
        return response()->json([
            'res'     => false,
            'message' => 'El servicio con ID ' . $request->id_servicio . ' no existe.'
        ], 404);

    } catch (\Exception $e) {
      
        return response()->json([
            'res'     => false,
            'message' => 'Error interno en el servidor.'
        ], 500);
    }    
    return response()->json([$servicio]);
    }

    //Elimina permanentemente (Hard Delete) un servicio de la base de datos
    public function destroy($id)
    {
      try
      {
       
       $servicio = DB::table('servicio')->where('id_servicio', $id_servicio)->first();
        DB::table('servicio')->where('id_servicio', $id_servicio)->update([
            'visibilidad' => 'eliminado'
        ]);

       return response()->json([
            'res'     => true,
            'message' => 'Servicio Eliminado Correctamente',
            'data'    => $servicio
        ], 200);
    } catch (\Exception $e) {
      
        return response()->json([
            'res'     => false,
            'message' => 'Error interno en el servidor.'
        ], 500);
    }    
    }

    public function cambiarEstado($id)
    {
        try{

            $servicio = DB::table('servicio')->where('id_servicio', $id_servicio)->first();
            $nuevoEstado = $servicio->visibilidad == 'visible' ? 'invisible' : 'visible';

            DB::table('servicio')->where('id_servicio', $id_servicio)->update([
                  'visibilidad' => $nuevoEstado
            ]);

        return response()->json([
            'res' => true,
            'message'=>'Cambiado correctamente',
            'data'=>$servicio
        ],200);

        }catch(\Exception $e)
        {
            \Log::error("Error al cambiar estado del servicio ID $id: " . $e->getMessage());
            return response()->json([
                'res'=>false,
                'message'=>'No se cambio el registro',
            ],500);
        }
    }
}
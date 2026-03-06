<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Servicios;
use App\Http\Controllers\ServiciosController;

/*Route::prefix('/ServiciosV1')->group(function (){
    Route::get('/ObtenerServicios',[ServiciosController::class,'index'])
    ->middleware(['auth:sanctum', 'role:admin,trabajador,cliente']);

    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {

      Route::put('/CrearServicio',[ServiciosController::class,'store']);
      Route::delete('/EliminarServicio/{id}',[ServiciosController::class,'destroy']);
      Route::put('/CambiarServicio/{id}',[ServiciosController::class,'cambiarEstado']);
      Route::put('/ActualizarServicio/{id}',[ServiciosController::class,'update']);
    });
});


Route::prefix('v1')->group(function () {
    require __DIR__.'/routes_version/v1.php';
})/*->middleware('auth:sanctum')*/;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

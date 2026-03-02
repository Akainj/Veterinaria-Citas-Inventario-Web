<?php

use App\Http\Controllers\AnimalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RazaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MascotaController;
use Illuminate\Http\Request;
use App\Http\Controllers\ConsultaController;

// autenticación y manejo de cuentas
Route::prefix('auth')->group(function(){
Route::post('/CreateUserDigital',[AuthController::class,'CreateUserDigital']);
Route::post('/CreateUserIRL',[AuthController::class,'CreateUserIRL']);
Route::post('/CreateTrabajador',[AuthController::class,'CreateTrabajador']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout']);
});

// manejo de productos
Route::prefix('producto')->group(function(){
    Route::get('/index',[ProductoController::class,'index']);
    Route::post('/store',[ProductoController::class,'store']);
    Route::patch('/update/{id}',[ProductoController::class,'update']);
    Route::post('/search',[ProductoController::class,'search']);
  Route::delete('/delete/{id}',[ProductoController::class,'delete']);
});

// manejo de animales
Route::prefix('animal')->group(function(){
Route::get('/index',[AnimalController::class,'index']);
Route::Post('store',[AnimalController::class,'store']);
Route::Patch('/update/{id}',[AnimalController::class,'update']);
Route::post('/search',[AnimalController::class,'search']);
Route::delete('/delete/{id}',[AnimalController::class,'delete']);
});

// manejo de razas
Route::prefix('raza')->group(function(){
Route::apiResource('raza',RazaController::class); 
Route::post('cambiarEstado/{id}',[RazaController::class,'cambiarEstado']);  
});

// manejo de mascotas
Route::prefix('mascotas')->group(function() {
    Route::get('/', [MascotaController::class, 'index']);
    Route::get('/visibles', [MascotaController::class, 'indexVisibles']);
    //Route::get('/razas', [MascotaController::class, 'index_razas']);
    Route::post('/', [MascotaController::class, 'store']);
    Route::get('/{id}', [MascotaController::class, 'show']);
    Route::put('/{id}', [MascotaController::class, 'update']);
    Route::delete('/{id}', [MascotaController::class, 'destroy']);
});

// manejo de consultas
Route::prefix('consulta')->group(function() {
    Route::apiResource('consulta',ConsultaController::class)->except('destroy');
    Route::get('/obtenerPorCita/{citaId}',[ConsultaController::class,'obtenerPorCita']);
});
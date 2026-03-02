<?php

use App\Http\Controllers\AnimalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RazaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\CitaController;
use Illuminate\Http\Request;


Route::prefix('auth')->group(function(){
Route::post('/CreateUserDigital',[AuthController::class,'CreateUserDigital']);
Route::post('/CreateUserIRL',[AuthController::class,'CreateUserIRL']);
Route::post('/CreateTrabajador',[AuthController::class,'CreateTrabajador']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout']);
});

Route::middleware('auth:sanctum')->prefix('producto')->group(function(){
    Route::get('/index',[ProductoController::class,'index']);
    Route::post('/store',[ProductoController::class,'store']);
    Route::patch('/update/{id}',[ProductoController::class,'update']);
    Route::post('/search',[ProductoController::class,'search']);
});
//middleware('auth:sanctum')->
Route::prefix('animal')->group(function(){
Route::get('/index',[AnimalController::class,'index']);
Route::Post('store',[AnimalController::class,'store']);
Route::Patch('/update/{id}',[AnimalController::class,'update']);
Route::post('/search',[AnimalController::class,'search']);
Route::delete('/delete/{id}',[AnimalController::class,'delete']);
});
Route::prefix('raza')->group(function(){
Route::apiResource('raza',RazaController::class); 
Route::post('cambiarEstado/{id}',[RazaController::class,'cambiarEstado']);  
});


Route::middleware('auth:sanctum')->prefix('cita')->group(function(){
Route::get('/index',[CitaController::class,'index']);
Route::get('/index/{}',[CitaController::class,'indexByUser']);
Route::post('/store',[CitaController::class,'store']);
Route::patch('/update/{id}',[CitaController::class,'update']);
Route::patch('/cancel/{id}',[CitaController::class,'cancel']);
Route::post('/changeStatus/{id}',[CitaController::class,'changeStatus']);
Route::post('/search',[CitaController::class,'search']);
});

Route::prefix('mascotas')->group(function() {
    Route::get('/', [MascotaController::class, 'index']);
    Route::get('/visibles', [MascotaController::class, 'indexVisibles']);
    //Route::get('/razas', [MascotaController::class, 'index_razas']);
    Route::post('/', [MascotaController::class, 'store']);
    Route::get('/{id}', [MascotaController::class, 'show']);
    Route::put('/{id}', [MascotaController::class, 'update']);
    Route::delete('/{id}', [MascotaController::class, 'destroy']);
});
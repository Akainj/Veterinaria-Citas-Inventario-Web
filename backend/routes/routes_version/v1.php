<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RazaController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function(){
Route::post('/CreateUserDigital',[AuthController::class,'CreateUserDigital']);
Route::post('/CreateUserIRL',[AuthController::class,'CreateUserIRL']);
Route::post('/CreateTrabajador',[AuthController::class,'CreateTrabajador']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout']);
});

Route::prefix('raza')->group(function(){
Route::apiResource('raza',RazaController::class); 
Route::post('cambiarEstado/{id}',[RazaController::class,'cambiarEstado']);   
});
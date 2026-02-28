<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
Route::prefix('auth')->group(function(){
Route::post('/CreateUserDigital',[AuthController::class,'CreateUserDigital']);
Route::post('/CreateUserIRL',[AuthController::class,'CreateUserIRL']);
Route::post('/CreateTrabajador',[AuthController::class,'CreateTrabajador']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout']);
});

Route::prefix('producto')->group(function(){
    Route::get('/index',[ProductoController::class,'index']);
    Route::post('/store',[ProductoController::class,'store']);
    Route::patch('/update/{id}',[ProductoController::class,'update']);
    Route::post('/search',[ProductoController::class,'search']);
});
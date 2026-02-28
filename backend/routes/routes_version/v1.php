<?php

use App\Http\Controllers\AnimalController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
Route::prefix('auth')->group(function(){
Route::post('/CreateUserDigital',[AuthController::class,'CreateUserDigital']);
Route::post('/CreateUserIRL',[AuthController::class,'CreateUserIRL']);
Route::post('/CreateTrabajador',[AuthController::class,'CreateTrabajador']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout']);
});


Route::prefix('animal')->group(function(){
Route::get('/index',[AnimalController::class,'index']);
Route::Post('store',[AnimalController::class,'store']);
Route::Patch('/update/{id}',[AnimalController::class,'update']);
Route::post('/search',[AnimalController::class,'search']);
});
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {
    require __DIR__.'/routes_version/v1.php';
})/*->middleware('auth:sanctum')*/;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

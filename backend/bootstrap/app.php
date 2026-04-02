<?php

use App\Models\Productos;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\Access\AuthorizationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
   /* ->withMiddleware(function (Middleware $middleware): void {
       $middleware->alias([
        'checkRole' => \App\Http\Middleware\Servicios::class,
    ]);*/
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            \Illuminate\Http\Middleware\HandleCors::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function(AuthorizationException $e,$request){
           return response()->json([
            'data' => null,
            'message' => 'No tienes permisos para realizar esta acción',
            'error' => $e->getMessage()
           ],403);
        });
    })->create();

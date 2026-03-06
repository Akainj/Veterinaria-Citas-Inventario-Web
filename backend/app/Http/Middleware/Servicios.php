<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Servicios
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
  /* public function handle(Request $request, Closure $next, ...$roles): Response
{
    if (!auth()->check()) {
        return response()->json(['message' => 'No autenticado'], 401);
    }

    $user = auth()->user();

    if (!$user->roles()->whereIn('nombre', $roles)->exists()) {
        return response()->json([
            'message' => 'Acceso denegado: Tu rol no tiene permisos para esta acción.'
        ], 403);
    }

    return $next($request);
}
    */
}

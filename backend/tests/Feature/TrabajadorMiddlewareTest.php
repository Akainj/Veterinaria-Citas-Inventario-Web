<?php

use App\Models\User;
use App\Models\Rol;
use App\Http\Middleware\TrabajadorMiddleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Testing\RefreshDatabase; 

uses(RefreshDatabase::class);

test('trabajador middleware con usuario trabajador', function () {
    $rolTrabajador = Rol::factory()->create(['nombre' => 'trabajador']);
    $userTrabajador = User::factory()->create(['rol_id' => $rolTrabajador->id]);

    Route::middleware([TrabajadorMiddleware::class])->get('/ruta-trabajador', function() {
        return response()->json('Acceso autorizado a trabajador', 200);
    });

    $response = $this->actingAs($userTrabajador)->getJson('/ruta-trabajador');
    $response->assertStatus(200);
});

test('trabajador middleware con usuario admin', function () {
    $rolAdmin = Rol::factory()->create(['nombre' => 'administrador']);
    $userAdmin = User::factory()->create(['rol_id' => $rolAdmin->id]);

    Route::middleware([TrabajadorMiddleware::class])->get('/ruta-trabajador', function() {
        return response()->json('Acceso autorizado a trabajador', 200);
    });

    $response = $this->actingAs($userAdmin)->getJson('/ruta-trabajador');
    $response->assertStatus(200); 
});

test('trabajador middleware con usuario cliente', function () {
    $rolCliente = Rol::factory()->create(['nombre' => 'cliente']);
    $userCliente = User::factory()->create(['rol_id' => $rolCliente->id]);

    Route::middleware([TrabajadorMiddleware::class])->get('/ruta-trabajador', function() {
        return response()->json('Acceso autorizado a trabajador', 200);
    });

    $response = $this->actingAs($userCliente)->getJson('/ruta-trabajador');
    $response->assertStatus(403);
});
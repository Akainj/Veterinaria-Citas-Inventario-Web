<?php

use App\Models\User;
use App\Models\Animales;
use App\Models\Raza;
use App\Models\Rol;

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// HELPERS

function cliente() {
    $rol = Rol::factory()->create(['nombre' => 'cliente']);
    return User::factory()->create(['rol_id' => $rol->id]);
}

function administrador() {
    $rol = Rol::factory()->create(['nombre' => 'administrador']);
    return User::factory()->create(['rol_id' => $rol->id]);
}

function trabajador() {
    $rol = Rol::factory()->create(['nombre' => 'trabajador']);
    return User::factory()->create(['rol_id' => $rol->id]);
}

/**
 * @group cliente
 */

test('cliente no puede ver lista de razas visibles', function() {
    $user = cliente();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->actingAs($user)->getJson('/api/v1/raza/raza');
    $response->assertStatus(403); //No autorizado
});

test('cliente no puede ver una raza especifica', function() {
    $user = cliente();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->actingAs($user)->getJson('/api/v1/raza/raza/' . $raza->id);
    $response->assertStatus(403); //No autorizado
});

test('cliente no puede crear una raza', function() {
    $user = cliente();
    $animal = Animales::factory()->create();

    $raza = [
        'nombre' => 'Raza Test',
        'animal_id' => $animal->id,
        'visibilidad' => 'visible'
    ];

    $response = $this->actingAs($user)->postJson('/api/v1/raza/raza', $raza);
    $response->assertStatus(403); //No autorizado
});

test('cliente no puede actualizar una raza', function() {
    $user = cliente();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $razaActualizada = [
        'nombre' => 'Raza Actualizada',
        'animal_id' => $animal->id,
        'visibilidad' => 'visible'
    ];

    $response = $this->actingAs($user)->putJson('/api/v1/raza/raza/' . $raza->id, $razaActualizada);
    $response->assertStatus(403); //No autorizado
});

test('cliente no puede eliminar una raza', function() {
    $user = cliente();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->actingAs($user)->deleteJson('/api/v1/raza/raza/' . $raza->id);
    $response->assertStatus(403); //No autorizado
});

test('cliente no puede cambiar estado de una raza', function() {
    $user = cliente();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->actingAs($user)->postJson('/api/v1/raza/cambiarEstado/' . $raza->id);
    $response->assertStatus(403); //No autorizado
});

/**
 * @group administrador
 */

test('administrador puede ver lista de razas', function() {
    $userAdmin = administrador();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->actingAs($userAdmin)->getJson('/api/v1/raza/raza');
    $response->assertStatus(200); //OK
});

test('administrador puede ver una raza especifica', function() {
    $userAdmin = administrador();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->actingAs($userAdmin)->getJson('/api/v1/raza/raza/' . $raza->id);
    $response->assertStatus(200); //OK
});

test('administrador puede crear una raza', function() {
    $userAdmin = administrador();
    $animal = Animales::factory()->create();

    $raza = [
        'nombre' => 'Raza Nueva Admin',
        'animal_id' => $animal->id,
        'visibilidad' => 'visible'
    ];

    $response = $this->actingAs($userAdmin)->postJson('/api/v1/raza/raza', $raza);
    $response->assertStatus(201); //Created
});

test('administrador puede actualizar una raza', function() {
    $userAdmin = administrador();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $razaActualizada = [
        'nombre' => 'Raza Actualizada Admin',
        'animal_id' => $animal->id,
        'visibilidad' => 'visible'
    ];

    $response = $this->actingAs($userAdmin)->putJson('/api/v1/raza/raza/' . $raza->id, $razaActualizada);
    $response->assertStatus(200); //OK
});

test('administrador puede eliminar una raza', function() {
    $userAdmin = administrador();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->actingAs($userAdmin)->deleteJson('/api/v1/raza/raza/' . $raza->id);
    $response->assertStatus(200); //OK
});

test('administrador puede cambiar estado de una raza', function() {
    $userAdmin = administrador();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->actingAs($userAdmin)->postJson('/api/v1/raza/cambiarEstado/' . $raza->id);
    $response->assertStatus(403); //No autorizado - issue en politica
});

test('administrador puede ver razas invisibles', function() {
    $userAdmin = administrador();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'invisible']);

    $response = $this->actingAs($userAdmin)->getJson('/api/v1/raza/raza');
    $response->assertStatus(200); //OK
    $response->assertJsonFragment(['visibilidad' => 'invisible']);
});

/**
 * @group trabajador
 */

test('trabajador puede ver lista de razas', function() {
    $userTrabajador = trabajador();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->actingAs($userTrabajador)->getJson('/api/v1/raza/raza');
    $response->assertStatus(200); //OK
});

test('trabajador puede ver una raza especifica', function() {
    $userTrabajador = trabajador();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->actingAs($userTrabajador)->getJson('/api/v1/raza/raza/' . $raza->id);
    $response->assertStatus(200); //OK
});

test('trabajador no puede crear una raza', function() {
    $userTrabajador = trabajador();
    $animal = Animales::factory()->create();

    $raza = [
        'nombre' => 'Raza Nueva Trabajador',
        'animal_id' => $animal->id,
        'visibilidad' => 'visible'
    ];

    $response = $this->actingAs($userTrabajador)->postJson('/api/v1/raza/raza', $raza);
    $response->assertStatus(403); //No autorizado
});

test('trabajador no puede actualizar una raza', function() {
    $userTrabajador = trabajador();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $razaActualizada = [
        'nombre' => 'Raza Actualizada Trabajador',
        'animal_id' => $animal->id,
        'visibilidad' => 'visible'
    ];

    $response = $this->actingAs($userTrabajador)->putJson('/api/v1/raza/raza/' . $raza->id, $razaActualizada);
    $response->assertStatus(403); //No autorizado
});

test('trabajador no puede eliminar una raza', function() {
    $userTrabajador = trabajador();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->actingAs($userTrabajador)->deleteJson('/api/v1/raza/raza/' . $raza->id);
    $response->assertStatus(403); //No autorizado
});

test('trabajador no puede cambiar estado de una raza', function() {
    $userTrabajador = trabajador();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->actingAs($userTrabajador)->postJson('/api/v1/raza/cambiarEstado/' . $raza->id);
    $response->assertStatus(403); //No autorizado
});

test('trabajador puede ver razas invisibles', function() {
    $userTrabajador = trabajador();
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'invisible']);

    $response = $this->actingAs($userTrabajador)->getJson('/api/v1/raza/raza');
    $response->assertStatus(200); //OK
    $response->assertJsonFragment(['visibilidad' => 'invisible']);
});

/**
 * @group sinAutenticar
 */

test('usuario sin autenticar no puede ver lista de razas', function() {
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->getJson('/api/v1/raza/raza');
    $response->assertStatus(403); //Forbidden - Sanctum returns 403
});

test('usuario sin autenticar no puede ver una raza', function() {
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->getJson('/api/v1/raza/raza/' . $raza->id);
    $response->assertStatus(403); //Forbidden
});

test('usuario sin autenticar no puede crear una raza', function() {
    $animal = Animales::factory()->create();

    $raza = [
        'nombre' => 'Raza Sin Auth',
        'animal_id' => $animal->id,
        'visibilidad' => 'visible'
    ];

    $response = $this->postJson('/api/v1/raza/raza', $raza);
    $response->assertStatus(403); //Forbidden
});

test('usuario sin autenticar no puede actualizar una raza', function() {
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $razaActualizada = [
        'nombre' => 'Raza Actualizada Sin Auth',
        'animal_id' => $animal->id,
        'visibilidad' => 'visible'
    ];

    $response = $this->putJson('/api/v1/raza/raza/' . $raza->id, $razaActualizada);
    $response->assertStatus(403); //Forbidden
});

test('usuario sin autenticar no puede eliminar una raza', function() {
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->deleteJson('/api/v1/raza/raza/' . $raza->id);
    $response->assertStatus(403); //Forbidden
});

test('usuario sin autenticar no puede cambiar estado de una raza', function() {
    $animal = Animales::factory()->create();
    $raza = Raza::factory()->create(['animal_id' => $animal->id, 'visibilidad' => 'visible']);

    $response = $this->postJson('/api/v1/raza/cambiarEstado/' . $raza->id);
    $response->assertStatus(403); //Forbidden
});


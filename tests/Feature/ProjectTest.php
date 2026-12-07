<?php

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

test('usuario autenticado puede consultar listado de proyectos y ver texto', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['title' => 'Proyecto Alpha']);

    $this->actingAs($user)
        ->get(route('projects.index'))
        ->assertStatus(200)
        ->assertSee('Proyecto Alpha');
});

test('usuario autenticado puede crear un proyecto y redirige', function () {
    Mail::fake();
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('projects.store'), [
        'title' => 'Nuevo Sistema Web',
        'description' => 'Descripción detallada del proyecto final en Laravel.',
        'status' => 'pendiente',
        'due_date' => now()->addDays(5)->format('Y-m-d'),
    ]);

    $response->assertRedirect(route('projects.index'));
    $this->assertDatabaseHas('projects', ['title' => 'Nuevo Sistema Web']);
});

test('enviar peticion POST con datos invalidos devuelve errores de validacion', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('projects.store'), [
        'title' => '', // Faltante
        'description' => 'Corto', // Menor a 10 caracteres
        'status' => 'invalido',
        'due_date' => '2020-01-01', // Fecha pasada
    ]);

    $response->assertSessionHasErrors(['title', 'description', 'status', 'due_date']);
});

test('usuario dueño puede eliminar su proyecto mediante soft delete y redirige', function () {
    $user = User::factory()->create();
    $project = Project::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->delete(route('projects.destroy', $project));

    $response->assertRedirect(route('projects.index'));
    $this->assertSoftDeleted('projects', ['id' => $project->id]);
});
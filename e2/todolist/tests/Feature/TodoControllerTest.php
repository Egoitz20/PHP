<?php

use App\Models\Todo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists all todos', function () {
    Todo::factory()->count(2)->create();

    $response = $this->getJson('/api/todos');

    $response->assertOk()
        ->assertJson(['success' => true])
        ->assertJsonCount(2, 'data');
});

it('creates a todo', function () {
    $user = User::factory()->create();

    $response = $this->postJson('/api/todos', [
        'title' => 'Comprar pan',
        'description' => 'Ir a la panadería',
        'state' => 'pending',
        'priority' => 1,
        'user_id' => $user->id,
    ]);

    $response->assertCreated()
        ->assertJsonFragment(['title' => 'Comprar pan']);
    $this->assertDatabaseHas('todos', ['title' => 'Comprar pan']);
});

it('shows a todo', function () {
    $todo = Todo::factory()->create();

    $response = $this->getJson("/api/todos/{$todo->id}");

    $response->assertOk()
        ->assertJsonFragment([
            'id' => $todo->id,
            'title' => $todo->title,
        ]);
});

it('updates a todo', function () {
    $todo = Todo::factory()->create(['state' => 'pending']);

    $response = $this->putJson("/api/todos/{$todo->id}", [
        'title' => 'Título actualizado',
        'state' => 'done',
    ]);

    $response->assertOk()
        ->assertJsonFragment([
            'title' => 'Título actualizado',
            'state' => 'done',
        ]);
    $this->assertDatabaseHas('todos', [
        'id' => $todo->id,
        'title' => 'Título actualizado',
        'state' => 'done',
    ]);
});

it('deletes a todo', function () {
    $todo = Todo::factory()->create();

    $response = $this->deleteJson("/api/todos/{$todo->id}");

    $response->assertNoContent();
    $this->assertModelMissing($todo);
});

it('returns 404 when todo does not exist', function () {
    $this->getJson('/api/todos/9999')->assertNotFound();
});

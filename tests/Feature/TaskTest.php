<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class Tasktest extends TestCase
{
    /**
     * A basic feature test example.
     */
    // public function test_example(): void
    // {
    //     $response = $this->get('/');

    //     $response->assertStatus(200);
    // }

    public function test_user_can_create_task()
{
    $user = \App\Models\User::factory()->create();

    $token = $user->createToken('test')->accessToken;

    $response = $this->withHeaders([
        'Authorization' => 'Bearer ' . $token
    ])->postJson('/api/tasks', [
        'title' => 'Test Task',
        'description' => 'Test Desc',
        'due_date' => '2026-03-30',
        'status' => 'in-progress'
    ]);

    $response->assertStatus(201);
}
}

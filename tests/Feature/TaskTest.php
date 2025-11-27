<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    protected function authenticate()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;
        return ['user' => $user, 'token' => $token];
    }

    public function test_authenticated_user_can_create_task(): void
    {
        $auth = $this->authenticate();

        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->postJson('/api/tasks', [
                'title' => 'New Task',
                'description' => 'Task description',
                'status' => 'pending',
                'due_date' => '2025-12-31',
            ]);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'title' => 'New Task',
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'New Task',
            'user_id' => $auth['user']->id,
        ]);
    }

    public function test_unauthenticated_user_cannot_create_task(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'New Task',
            'description' => 'Task description',
            'status' => 'pending',
            'due_date' => '2025-12-31',
        ]);

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_list_tasks(): void
    {
        $auth = $this->authenticate();

        Task::factory(3)->create(['user_id' => $auth['user']->id]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'meta',
                    'data',
                ],
            ]);
    }

    public function test_user_can_only_update_own_task(): void
    {
        $auth = $this->authenticate();
        $otherUser = User::factory()->create();

        $myTask = Task::factory()->create(['user_id' => $auth['user']->id]);
        $otherTask = Task::factory()->create(['user_id' => $otherUser->id]);

        // Can update own task
        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->putJson("/api/tasks/{$myTask->id}", [
                'title' => 'Updated Task',
            ]);
        $response->assertStatus(200);

        // Cannot update other's task
        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->putJson("/api/tasks/{$otherTask->id}", [
                'title' => 'Updated Task',
            ]);
        $response->assertStatus(403);
    }

    public function test_user_can_only_delete_own_task(): void
    {
        $auth = $this->authenticate();
        $otherUser = User::factory()->create();

        $myTask = Task::factory()->create(['user_id' => $auth['user']->id]);
        $otherTask = Task::factory()->create(['user_id' => $otherUser->id]);

        // Cannot delete other's task
        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->deleteJson("/api/tasks/{$otherTask->id}");
        $response->assertStatus(403);

        // Can delete own task
        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->deleteJson("/api/tasks/{$myTask->id}");
        $response->assertStatus(200);

        $this->assertDatabaseMissing('tasks', ['id' => $myTask->id]);
    }

    public function test_task_requires_validation(): void
    {
        $auth = $this->authenticate();

        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->postJson('/api/tasks', [
                'title' => '', // Empty title
                'due_date' => 'invalid-date',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'due_date']);
    }

    public function test_user_can_get_my_tasks(): void
    {
        $auth = $this->authenticate();
        $otherUser = User::factory()->create();

        Task::factory(2)->create(['user_id' => $auth['user']->id]);
        Task::factory(3)->create(['user_id' => $otherUser->id]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->getJson('/api/tasks/my-tasks');

        $response->assertStatus(200);

        $data = $response->json('data.data');
        $this->assertCount(2, $data);
    }

    public function test_user_can_get_assigned_tasks(): void
    {
        $auth = $this->authenticate();
        $owner = User::factory()->create();

        Task::factory(2)->create([
            'user_id' => $owner->id,
            'assigned_to' => $auth['user']->id,
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->getJson('/api/tasks/assigned-to-me');

        $response->assertStatus(200);

        $data = $response->json('data.data');
        $this->assertCount(2, $data);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewCommentNotification;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    protected function authenticate()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;
        return ['user' => $user, 'token' => $token];
    }

    public function test_user_can_create_comment_on_task(): void
    {
        $auth = $this->authenticate();
        $task = Task::factory()->create(['user_id' => $auth['user']->id]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->postJson('/api/comments', [
                'task_id' => $task->id,
                'content' => 'This is a comment',
            ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('comments', [
            'task_id' => $task->id,
            'content' => 'This is a comment',
            'user_id' => $auth['user']->id,
        ]);
    }

    public function test_task_owner_receives_notification_on_new_comment(): void
    {
        Notification::fake();

        $taskOwner = User::factory()->create();
        $commenter = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $taskOwner->id]);

        $token = $commenter->createToken('test-token')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/comments', [
                'task_id' => $task->id,
                'content' => 'New comment',
            ]);

        Notification::assertSentTo($taskOwner, NewCommentNotification::class);
    }

    public function test_user_can_list_task_comments(): void
    {
        $auth = $this->authenticate();
        $task = Task::factory()->create(['user_id' => $auth['user']->id]);

        Comment::factory(5)->create(['task_id' => $task->id]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->getJson("/api/tasks/{$task->id}/comments");

        $response->assertStatus(200);

        $data = $response->json('data.data');
        $this->assertCount(5, $data);
    }

    public function test_user_can_only_update_own_comment(): void
    {
        $auth = $this->authenticate();
        $otherUser = User::factory()->create();
        $task = Task::factory()->create();

        $myComment = Comment::factory()->create([
            'task_id' => $task->id,
            'user_id' => $auth['user']->id,
        ]);

        $otherComment = Comment::factory()->create([
            'task_id' => $task->id,
            'user_id' => $otherUser->id,
        ]);

        // Can update own comment
        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->putJson("/api/comments/{$myComment->id}", [
                'content' => 'Updated comment',
            ]);
        $response->assertStatus(200);

        // Cannot update other's comment
        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->putJson("/api/comments/{$otherComment->id}", [
                'content' => 'Updated comment',
            ]);
        $response->assertStatus(403);
    }

    public function test_user_can_only_delete_own_comment(): void
    {
        $auth = $this->authenticate();
        $otherUser = User::factory()->create();
        $task = Task::factory()->create();

        $myComment = Comment::factory()->create([
            'task_id' => $task->id,
            'user_id' => $auth['user']->id,
        ]);

        $otherComment = Comment::factory()->create([
            'task_id' => $task->id,
            'user_id' => $otherUser->id,
        ]);

        // Cannot delete other's comment
        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->deleteJson("/api/comments/{$otherComment->id}");
        $response->assertStatus(403);

        // Can delete own comment
        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->deleteJson("/api/comments/{$myComment->id}");
        $response->assertStatus(200);
    }

    public function test_comment_requires_content(): void
    {
        $auth = $this->authenticate();
        $task = Task::factory()->create();

        $response = $this->withHeader('Authorization', 'Bearer ' . $auth['token'])
            ->postJson('/api/comments', [
                'task_id' => $task->id,
                'content' => '',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['content']);
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
use App\Models\Comment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create test users
        $users = User::factory(5)->create();

        // Create test user
        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create tasks
        Task::factory(10)->create([
            'user_id' => $testUser->id,
        ])->each(function ($task) use ($users) {
            // Add 2-5 comments per task
            Comment::factory(rand(2, 5))->create([
                'task_id' => $task->id,
                'user_id' => $users->random()->id,
            ]);
        });
    }
}

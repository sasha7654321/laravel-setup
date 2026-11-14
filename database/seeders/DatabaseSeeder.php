<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory(3)->create();

        $statuses = ['new', 'in_progress', 'done'];

        foreach ($users as $user) {

            for ($i = 0; $i < 2; $i++) {
                $project = Project::factory()->create([
                    'user_id' => $user->id,
                ]);

                for ($j = 0; $j < 5; $j++) {
                    $task = Task::factory()->create([
                        'project_id' => $project->id,
                        'author_id' => $user->id,
                        'assigned_to' => $users->random()->id,
                        'status' => $statuses[$j % 3],
                    ]);

                    $count = rand(2, 3);
                    $commenters = $users->shuffle()->take($count);

                    foreach ($commenters as $commenter) {
                        Comment::factory()->create([
                            'task_id' => $task->id,
                            'user_id' => $commenter->id,
                        ]);
                    }
                }
            }
        }
    }
}
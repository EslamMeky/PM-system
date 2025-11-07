<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Task;
use App\Models\User;
use App\Models\Comment;
use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);


         // 3 admins
        $admins = User::factory()->count(3)->admin()->create();

        // 3 managers
        $managers = User::factory()->count(3)->manager()->create();

        // 5 normal users
        $users = User::factory()->count(5)->create();

        // create 5 projects distributed to random admins
        $projects = Project::factory()->count(5)->make()->each(function($proj) use ($admins) {
            $proj->created_by = $admins->random()->id;
            $proj->save();
        });

        // create 10 tasks: link to projects, assign half to users/managers
        $allUsers = $users->concat($managers);
        $tasks = collect();
        for ($i=0; $i<10; $i++){
            $project = $projects->random();
            $task = Task::factory()->make([
                'project_id' => $project->id,
                'assigned_to' => $allUsers->random()->id,
            ]);
            $task->save();
            $tasks->push($task);
        }

        // 10 comments on random tasks by random users
        for ($i=0; $i<10; $i++){
            Comment::factory()->create([
                'task_id' => $tasks->random()->id,
                'user_id' => $users->random()->id,
                'body' => fake()->sentence(8),
            ]);
        }
    }
}

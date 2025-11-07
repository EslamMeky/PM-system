<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Task;
use App\Models\Project;
use App\Models\User;

class TaskFactory extends Factory {
    protected $model = Task::class;

    public function definition() {
        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(),
            'status' => $this->faker->randomElement(['pending','in-progress','done']),
            'due_date' => $this->faker->date(),
            'project_id' => Project::factory(),
            'assigned_to' => null,
        ];
    }
}

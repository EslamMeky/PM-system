<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Comment;
use App\Models\Task;
use App\Models\User;

class CommentFactory extends Factory {
    protected $model = Comment::class;

    public function definition() {
        return [
            'body' => $this->faker->sentence(8),
            'task_id' => Task::factory(),
            'user_id' => User::factory(),
        ];
    }
}

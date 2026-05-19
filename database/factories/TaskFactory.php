<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(['todo', 'backlog', 'in_progress', 'done']),
            'priority' => $this->faker->randomElement(['low', 'medium', 'high']),
            'due_date' => $this->faker->boolean(70) ? $this->faker->dateTimeBetween('-1 week', '+2 weeks') : null,
            'creator_id' => User::factory(),
            'assigned_to' => $this->faker->boolean(80) ? User::factory() : null,
        ];
    }
}

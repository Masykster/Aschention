<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(['call', 'email', 'meeting', 'task']),
            'subject' => $this->faker->sentence(),
            'body' => $this->faker->paragraph(),
            'due_date' => $this->faker->dateTimeBetween('-1 month', '+1 month'),
            'completed_at' => $this->faker->boolean(50) ? $this->faker->dateTimeBetween('-1 month', 'now') : null,
        ];
    }
}

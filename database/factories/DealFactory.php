<?php

namespace Database\Factories;

use App\Models\Deal;
use App\Models\Company;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DealFactory extends Factory
{
    protected $model = Deal::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->catchPhrase() . ' Deal',
            'amount' => $this->faker->randomFloat(2, 1000, 100000),
            'currency' => 'USD',
            'close_date' => $this->faker->dateTimeBetween('now', '+6 months'),
            'pipeline_id' => 1,
            'stage_id' => $this->faker->numberBetween(1, 4),
            'contact_id' => Contact::factory(),
            'company_id' => Company::factory(),
            'owner_id' => User::factory(),
            'probability' => $this->faker->numberBetween(10, 100),
            'status' => $this->faker->randomElement(['open', 'won', 'lost']),
        ];
    }
}

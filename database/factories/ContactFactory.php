<?php

namespace Database\Factories;

use App\Models\Contact;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'mobile' => $this->faker->phoneNumber(),
            'job_title' => $this->faker->jobTitle(),
            'company_id' => Company::factory(),
            'owner_id' => User::factory(),
            'lead_status' => $this->faker->randomElement(['new', 'open', 'in_progress', 'unqualified']),
            'lifecycle_stage' => $this->faker->randomElement(['lead', 'mql', 'sql', 'customer']),
            'source' => $this->faker->randomElement(['Organic', 'Referral', 'Social', 'Direct']),
            'country' => $this->faker->country(),
            'city' => $this->faker->city(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'domain' => $this->faker->domainName(),
            'industry' => $this->faker->randomElement(['Tech', 'Finance', 'Healthcare', 'Retail', 'Education']),
            'country' => $this->faker->country(),
            'city' => $this->faker->city(),
            'phone' => $this->faker->phoneNumber(),
            'employee_count' => $this->faker->numberBetween(1, 1000),
            'annual_revenue' => $this->faker->randomFloat(2, 10000, 10000000),
        ];
    }
}

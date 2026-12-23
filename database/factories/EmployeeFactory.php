<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    
    public function definition(): array
    {
        return [
            'name' =>fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),

            'designation' => fake()->randomElement([
                'HR Manager',
                'Software Developer',
                'Accountant',
                'Sales Executive',
                'Team Leader',
                'Marketing Executive',
            ]),

            'salary' => fake()->numberBetween(20000, 100000),
            'joining_date' => fake()->date(),

            'status' => fake()->boolean(),
        ];
    }
}

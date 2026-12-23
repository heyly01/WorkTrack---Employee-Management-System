<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Sales',
                'Operations',
                'Customer Support',
                'Research and Development',
                'Legal',
                'Administration',
            ]),

            'description' => fake()->sentence(),

            'status' => fake()->randomElement([
                'Active',
                'Inactive',
            ]),
        ];
    }
}

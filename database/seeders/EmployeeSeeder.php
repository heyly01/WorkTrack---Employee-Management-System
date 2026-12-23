<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Department;

class EmployeeSeeder extends Seeder
{
   
    public function run(): void
    {
        $departments = Department::all();

        if($departments->isEmpty()) {
            $this->command->error('No departments found!');
            return;
        }

        Employee::factory()->count(20)->make()->each(function ($employee) use ($departments) {
            $employee->department_id = $departments->random()->getKey();
            $employee->save();
        });

        $this->command->info('20 employees created successfully!');
    }
}

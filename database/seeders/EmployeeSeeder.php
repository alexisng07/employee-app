<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $departments = ['Engineering', 'Sales', 'Marketing', 'HR', 'Finance', 'Operations'];
        $positions = ['Manager', 'Executive', 'Senior Executive', 'Team Lead', 'Officer', 'Analyst'];

        for ($i = 1; $i <= 60; $i++) {
            Employee::create([
                'employee_code' => 'EMP-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'name' => fake()->name(),
                'email' => "employee{$i}@" . Str::slug(fake()->company()) . '.com',
                'phone' => fake()->phoneNumber(),
                'department' => $departments[array_rand($departments)],
                'position' => $positions[array_rand($positions)],
                'salary' => fake()->numberBetween(3000, 15000),
                'hire_date' => fake()->dateTimeBetween('-8 years', 'now')->format('Y-m-d'),
                'status' => fake()->randomElement(['active', 'active', 'active', 'inactive']),
            ]);
        }
    }
}

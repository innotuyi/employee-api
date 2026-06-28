<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Employee> */
class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'department' => fake()->randomElement(['Engineering', 'HR', 'Finance', 'Marketing', 'Sales']),
            'position' => fake()->jobTitle(),
            'salary' => fake()->randomFloat(2, 30000, 150000),
            'hire_date' => fake()->date(),
            'user_id' => User::factory(),
        ];
    }
}

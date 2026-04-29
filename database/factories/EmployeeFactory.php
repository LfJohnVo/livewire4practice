<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $departments = ['Human Resources', 'Engineering', 'Marketing', 'Sales', 'Finance', 'IT', 'Operations', 'Customer Support'];
        $positions = ['Manager', 'Software Engineer', 'Designer', 'Data Analyst', 'Coordinator', 'Director', 'Specialist', 'Consultant', 'Technician'];

        return [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'department' => $this->faker->randomElement($departments),
            'position' => $this->faker->randomElement($positions),
            'salary' => $this->faker->numberBetween(1000, 10000),
            'hire_date' => $this->faker->date,
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}

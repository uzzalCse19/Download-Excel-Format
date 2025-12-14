<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Employee::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $positions = ['Developer', 'Designer', 'Manager', 'QA', 'DevOps', 'HR', 'Sales'];
        $offices = ['New York', 'London', 'Tokyo', 'Mumbai', 'Sydney', 'Berlin', 'Toronto'];

        return [
            'name' => $this->faker->name(),
            'position' => $this->faker->randomElement($positions),
            'office' => $this->faker->randomElement($offices),
            'age' => $this->faker->numberBetween(20, 65),
            'start_date' => $this->faker->date(),
            'salary' => '$' . number_format($this->faker->numberBetween(30000, 150000)),
        ];
    }
}

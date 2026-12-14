<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->firstName(),
            'surnames' => fake()->lastName().' '.fake()->lastName(),
            'age' => fake()->numberBetween(18, 25),
            'group_id' => Group::factory(),
            // Anticuado:
            // 'name' => fake()->name(),
            // 'surnames' => fake()->surnames(),
            // 'age' => fake()->age()
        ];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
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
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'grade' => fake()->randomElement(['11 PPLG 2', '11 PPLG 1']),
            'gender' => fake()->randomElement(['male', 'female']),
            'birthday' => fake()->date('Y-m-d', '-15 years'),
            'address' => fake()->address(),
        ];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SemesterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Ganjil 2025/2026', 'Genap 2025/2026', 'Ganjil 2026/2027']),
            'code' => fake()->unique()->numerify('202#'),
            'start_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'end_date' => fake()->dateTimeBetween('now', '+1 year'),
            'is_active' => false,
        ];
    }
}

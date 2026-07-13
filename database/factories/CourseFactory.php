<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('IF###'),
            'name' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'credits' => fake()->numberBetween(1, 6),
            'semester' => fake()->randomElement(['Ganjil 2025/2026', 'Genap 2025/2026']),
            'dosen_id' => User::factory(),
        ];
    }
}

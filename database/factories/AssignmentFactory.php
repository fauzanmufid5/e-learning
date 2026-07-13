<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssignmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'deadline' => now()->addDays(fake()->numberBetween(1, 30)),
            'max_score' => 100,
            'file_path' => null,
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'duration' => fake()->numberBetween(10, 120),
            'start_time' => now(),
            'end_time' => now()->addHour(),
            'max_score' => 100,
            'is_active' => true,
        ];
    }
}

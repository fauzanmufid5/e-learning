<?php

namespace Database\Factories;

use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'quiz_id' => Quiz::factory(),
            'type' => 'multiple_choice',
            'question' => fake()->sentence(),
            'options' => ['A. ' . fake()->word(), 'B. ' . fake()->word(), 'C. ' . fake()->word(), 'D. ' . fake()->word()],
            'answer' => 'A. ' . fake()->word(),
            'score' => 1,
            'order' => fake()->numberBetween(1, 10),
        ];
    }
}

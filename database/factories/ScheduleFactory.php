<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'day' => fake()->randomElement(['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu']),
            'start_time' => '08:00',
            'end_time' => '09:30',
            'room' => fake()->bothify('Room ##'),
            'building' => fake()->bothify('Building ?'),
            'semester' => 'Ganjil 2025/2026',
        ];
    }
}

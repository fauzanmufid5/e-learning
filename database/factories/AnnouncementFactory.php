<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnnouncementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'content' => fake()->paragraph(),
            'type' => fake()->randomElement(['umum', 'akademik', 'darurat']),
            'target_role' => fake()->randomElement(['all', 'dosen', 'mahasiswa']),
            'course_id' => null,
            'author_id' => User::factory(),
            'is_pinned' => false,
            'published_at' => now(),
        ];
    }
}

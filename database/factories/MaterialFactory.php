<?php

namespace Database\Factories;

use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaterialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'module_id' => Module::factory(),
            'title' => fake()->sentence(2),
            'description' => fake()->paragraph(),
            'type' => fake()->randomElement(['document', 'video', 'link', 'file']),
            'file_path' => null,
            'file_type' => null,
            'file_size' => null,
            'url' => null,
            'order' => fake()->numberBetween(1, 10),
        ];
    }
}

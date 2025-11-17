<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // 'title' => $this->faker->sentence,
            // 'description' => $this->faker->paragraph,
            // 'long-description' => $this->faker->optional()->paragraphs(7, true),
            // 'due_date' => $this->faker->optional()->date(),
            // 'is_completed' => $this->faker->boolean(20),
            
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'long-description' => fake()->optional()->paragraphs(7, true),
            'due_date' => fake()->optional()->date(),
            'is_completed' => fake()->boolean(20),
        ];
    }
}

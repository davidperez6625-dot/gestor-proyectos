<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'user_id' => \App\Models\User::factory(),
        'title' => fake()->sentence(3),
        'description' => fake()->paragraph(),
        'status' => fake()->randomElement(['pendiente', 'en_progreso', 'completado']),
        'due_date' => fake()->dateTimeBetween('now', '+2 months')->format('Y-m-d'),
    ];
}
}

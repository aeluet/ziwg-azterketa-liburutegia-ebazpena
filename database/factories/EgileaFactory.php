<?php

namespace Database\Factories;

use App\Models\Egilea;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Egilea>
 */
class EgileaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'izena' => fake()->name(),
            'herrialdea' => fake()->optional()->country(),
        ];
    }
}

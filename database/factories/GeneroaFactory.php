<?php

namespace Database\Factories;

use App\Models\Generoa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Generoa>
 */
class GeneroaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'izena' => fake()->unique()->word(),
        ];
    }
}

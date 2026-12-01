<?php

namespace Database\Factories;

use App\Models\Egilea;
use App\Models\Generoa;
use App\Models\Liburua;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Liburua>
 */
class LiburuaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'izenburua' => rtrim(fake()->sentence(3), '.'),
            'isbn' => fake()->unique()->isbn13(),
            'orrialdeak' => fake()->numberBetween(80, 900),
            'prezioa' => fake()->randomFloat(2, 5, 40),
            'eskuragarri' => fake()->boolean(80),
            'azala' => null,
            'generoa_id' => Generoa::factory(),
            'egilea_id' => Egilea::factory(),
        ];
    }
}

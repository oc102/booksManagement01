<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->realText(50),
            'title_transcription' => strtoupper(fake()->text(30)),
            'author' => fake()->name(),
            'publisher' => fake()->company(),
            'published_at' => fake()->date(),
            'pages' => fake()->numberBetween(50, 1000),
            'acceptance_type' => fake()->randomElement(['購入', '寄贈', '交換']),
            'acceptance_date' => fake()->dateTimeBetween('-1 year')->format('Y-m-d'),
            'acceptance_source' => fake()->company(),
            'price' => fake()->numberBetween(500, 10000),
            'isbn' => fake()->numerify('978#########'),
            'ndc' => fake()->numerify('###'),
        ];
    }
}

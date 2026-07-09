<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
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
            'title' => fake()->sentence(2),
            'author' => fake()->name(),
            'category' => fake()->randomElement([
                'Programmation',
                'Mobile',
                'Réseaux',
                'Base de données'
            ]),
            'published_year' => fake()->numberBetween(2000, 2026),
            'price' => fake()->randomFloat(2, 50, 500),
            'quantity' => fake()->numberBetween(1, 50),
        ];
    }
}

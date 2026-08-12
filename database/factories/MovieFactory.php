<?php

namespace Database\Factories;

use App\Models\Movie;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => fake()->paragraph(),
            'duration_minutes' => fake()->numberBetween(80, 180),
            'language' => fake()->randomElement(['Français', 'Anglais', 'Arabe']),
            'poster' => null,
            'release_date' => fake()->dateTimeBetween('-1 year', '+6 months'),
            'age_rating' => fake()->randomElement(['Tout public', '12+', '16+', '18+']),
            'status' => fake()->randomElement(['a_l_affiche', 'bientot', 'termine']),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Lecon;
use App\Models\Matiere;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lecon>
 */
class LeconFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'matiere_id' => Matiere::factory(),
            'titre' => rtrim(fake()->sentence(4), '.'),
            'description' => fake()->paragraph(),
            'prix_heure' => fake()->randomElement([15, 20, 25, 30, 35, 40]),
            'duree_minutes' => fake()->randomElement([45, 60, 90, 120]),
            'places' => fake()->numberBetween(1, 8),
            'date_debut' => fake()->dateTimeBetween('+1 day', '+2 months'),
            'en_ligne' => false,
        ];
    }

    public function enLigne(): static
    {
        return $this->state(fn (array $attributes) => [
            'en_ligne' => true,
        ]);
    }
}

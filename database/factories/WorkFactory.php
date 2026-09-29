<?php

namespace Database\Factories;

use App\Models\Creator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Work>
 */
class WorkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'description' => fake()->paragraph(),
            'category' => fake()->randomElement(['Publikasi', 'Perlombaan']),
            'year' => fake()->numberBetween(2020, 2026),
            'photo' => 'works/'.fake()->uuid().'.webp',
        ];
    }

    /**
     * Setiap work wajib punya minimal satu creator.
     */
    public function withCreators(int $count = 1): static
    {
        return $this->hasAttached(Creator::factory()->count($count));
    }
}

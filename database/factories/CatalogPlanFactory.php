<?php

namespace Database\Factories;

use App\Models\CatalogPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CatalogPlan>
 */
class CatalogPlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(1),
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'price' => fake()->randomElement([500, 1200, 2300]),
            'items' => fake()->sentences(4),
        ];
    }
}

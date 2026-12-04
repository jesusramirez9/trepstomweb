<?php

namespace Database\Factories;

use App\Models\CatalogExtra;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CatalogExtra>
 */
class CatalogExtraFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
            'price' => fake()->randomElement([100, 200, 250, 400]),
            'sort' => 0,
        ];
    }
}

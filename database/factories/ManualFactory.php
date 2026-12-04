<?php

namespace Database\Factories;

use App\Models\Manual;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Manual>
 */
class ManualFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Manual '.fake()->word().'.pdf',
            'file_path' => 'manuales/'.fake()->uuid().'.pdf',
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\ClientActivity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClientActivity>
 */
class ClientActivityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'type' => 'nota',
            'description' => fake()->sentence(),
            'occurred_at' => now(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\ClientStatus;
use App\Models\Client;
use App\Rubro;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'contact_name' => fake()->name(),
            'business_name' => fake()->company(),
            'rubro' => fake()->randomElement(Rubro::cases()),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '+51 9'.fake()->numerify('## ### ###'),
            'status' => ClientStatus::Activo,
            'notes' => null,
        ];
    }

    /**
     * Prospecto creado solo con nombre y negocio.
     */
    public function prospect(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ClientStatus::Prospecto,
            'email' => null,
            'phone' => null,
        ]);
    }
}

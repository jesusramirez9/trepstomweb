<?php

namespace Database\Factories;

use App\LeadOrigen;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lead>
 */
class LeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'origen' => LeadOrigen::Cotizacion,
            'nombre' => fake()->name(),
            'empresa' => fake()->company(),
            'email' => fake()->safeEmail(),
            'telefono' => fake()->phoneNumber(),
            'rubro' => fake()->randomElement(['Gimnasio', 'Repostería', 'Veterinaria', 'Contabilidad', 'E-commerce', 'Otro']),
            'mensaje' => fake()->paragraph(),
        ];
    }

    /**
     * Lead capturado desde la calculadora de ahorro.
     */
    public function calculadora(): static
    {
        return $this->state(fn (array $attributes) => [
            'origen' => LeadOrigen::Calculadora,
            'nombre' => null,
            'empresa' => null,
            'telefono' => null,
            'rubro' => null,
            'mensaje' => null,
            'meta' => ['personas' => 3, 'horas' => 10, 'costo_hora' => 15],
        ]);
    }
}

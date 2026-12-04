<?php

namespace Database\Factories;

use App\CitaEstado;
use App\Models\Cita;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cita>
 */
class CitaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->name(),
            'contacto' => fake()->safeEmail(),
            'fecha' => now('America/Lima')->addWeekday()->toDateString(),
            'hora' => fake()->randomElement(['09:00', '10:00', '11:00', '15:00', '16:00', '17:00']),
            'estado' => CitaEstado::Pendiente,
        ];
    }

    /**
     * Cita cancelada (libera el horario).
     */
    public function cancelada(): static
    {
        return $this->state(fn (array $attributes) => [
            'estado' => CitaEstado::Cancelada,
        ]);
    }
}

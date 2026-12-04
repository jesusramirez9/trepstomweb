<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Proposal;
use App\ProposalStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Proposal>
 */
class ProposalFactory extends Factory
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
            'number' => 'P-'.now()->year.'-'.fake()->unique()->numerify('###'),
            'plan_key' => 'gestion',
            'plan_name' => 'Sistema de gestión',
            'plan_price' => 1200,
            'plan_items' => ['Clientes, citas o membresías', 'Cobros y recordatorios automáticos'],
            'discount_percent' => 0,
            'validity_days' => 15,
            'include_hosting' => true,
            'hosting_amount' => 300,
            'notes' => null,
            'status' => ProposalStatus::Borrador,
        ];
    }

    public function sent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProposalStatus::Enviada,
            'sent_at' => now(),
        ]);
    }

    public function accepted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProposalStatus::Aceptada,
            'sent_at' => now()->subDay(),
            'accepted_at' => now(),
        ]);
    }
}

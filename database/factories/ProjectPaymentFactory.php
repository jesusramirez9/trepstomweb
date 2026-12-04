<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\ProjectPayment;
use App\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProjectPayment>
 */
class ProjectPaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'concept' => 'Adelanto 50%',
            'amount' => 600,
            'paid_at' => today(),
            'method' => PaymentMethod::Yape,
            'voucher_name' => 'voucher.jpg',
            'uploaded_by_client' => false,
        ];
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes) => ['verified_at' => now()]);
    }
}

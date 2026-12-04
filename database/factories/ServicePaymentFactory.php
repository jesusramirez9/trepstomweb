<?php

namespace Database\Factories;

use App\Models\Service;
use App\Models\ServicePayment;
use App\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServicePayment>
 */
class ServicePaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_id' => Service::factory(),
            'period_start' => today(),
            'period_end' => today()->addYear(),
            'amount' => 300,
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

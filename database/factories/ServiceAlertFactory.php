<?php

namespace Database\Factories;

use App\MessageChannel;
use App\Models\Service;
use App\Models\ServiceAlert;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceAlert>
 */
class ServiceAlertFactory extends Factory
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
            'channels' => [MessageChannel::Correo->value, MessageChannel::Whatsapp->value],
            'sent_at' => now(),
        ];
    }
}

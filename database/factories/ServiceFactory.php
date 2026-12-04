<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Service;
use App\ServiceType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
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
            'domain' => fake()->unique()->domainWord().'.pe',
            'type' => ServiceType::DominioHosting,
            'expires_on' => today()->addMonths(6),
            'annual_amount' => 300,
        ];
    }

    /**
     * Servicio con accesos de cPanel y webmail cargados.
     */
    public function withAccess(): static
    {
        return $this->state(fn (array $attributes) => [
            'cpanel_url' => 'https://'.$attributes['domain'].':2083',
            'cpanel_user' => fake()->userName(),
            'cpanel_password' => fake()->password(10),
            'webmail_url' => 'https://'.$attributes['domain'].'/webmail',
            'mail_user' => 'contacto@'.$attributes['domain'],
            'mail_password' => fake()->password(10),
        ]);
    }
}

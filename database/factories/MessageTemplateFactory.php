<?php

namespace Database\Factories;

use App\Models\MessageTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MessageTemplate>
 */
class MessageTemplateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(1),
            'name' => fake()->sentence(3),
            'used_in' => fake()->sentence(3),
            'variables' => ['nombre', 'negocio'],
            'body' => 'Hola {nombre}, te saluda Trepstom.',
        ];
    }
}

<?php

namespace Database\Factories;

use App\InquirySource;
use App\InquiryStatus;
use App\Models\Inquiry;
use App\Rubro;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inquiry>
 */
class InquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'business_name' => fake()->company(),
            'email' => fake()->safeEmail(),
            'phone' => '+51 9'.fake()->numerify('## ### ###'),
            'rubro' => fake()->randomElement(Rubro::cases()),
            'source' => InquirySource::Formulario,
            'message' => fake()->paragraph(),
            'status' => InquiryStatus::Nueva,
            'received_at' => now(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\MessageChannel;
use App\Models\Inquiry;
use App\Models\InquiryReply;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InquiryReply>
 */
class InquiryReplyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'inquiry_id' => Inquiry::factory(),
            'body' => fake()->paragraph(),
            'channels' => [MessageChannel::Correo->value],
            'sent_at' => now(),
        ];
    }
}

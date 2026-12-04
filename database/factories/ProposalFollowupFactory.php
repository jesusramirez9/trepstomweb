<?php

namespace Database\Factories;

use App\MessageChannel;
use App\Models\Proposal;
use App\Models\ProposalFollowup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProposalFollowup>
 */
class ProposalFollowupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'proposal_id' => Proposal::factory(),
            'channels' => [MessageChannel::Correo->value],
            'sent_at' => now(),
        ];
    }
}

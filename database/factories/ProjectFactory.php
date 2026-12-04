<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Project;
use App\ProjectStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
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
            'name' => 'Sistema de gestión',
            'total' => 1200,
            'status' => ProjectStatus::EnCurso,
            'started_at' => today(),
        ];
    }
}

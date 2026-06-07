<?php

namespace Database\Factories;

use App\Models\Mission;
use App\Models\MissionSubmission;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MissionSubmission>
 */
class MissionSubmissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'mission_id' => Mission::factory(),
            'user_id' => User::factory()->state(['role' => 'mahasiswa']),
            'content' => fake()->paragraph(4),
            'attachment_url' => fake()->optional()->url(),
            'project_url' => fake()->optional()->url(),
            'notes' => fake()->optional()->sentence(12),
            'status' => fake()->randomElement(['submitted', 'reviewed', 'approved', 'rejected']),
            'submitted_at' => now()->subDays(fake()->numberBetween(0, 14)),
            'completed_at' => fake()->optional()->dateTimeBetween('-7 days', 'now'),
        ];
    }
}

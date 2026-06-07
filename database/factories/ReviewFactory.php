<?php

namespace Database\Factories;

use App\Models\MissionSubmission;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'mission_submission_id' => MissionSubmission::factory(),
            'reviewer_id' => User::factory()->state(['role' => 'admin']),
            'score' => fake()->numberBetween(60, 100),
            'rating' => fake()->numberBetween(3, 5),
            'feedback' => fake()->sentence(14),
            'status' => fake()->randomElement(['pending', 'approved', 'rejected', 'revision']),
            'reviewed_at' => now()->subDays(fake()->numberBetween(0, 7)),
        ];
    }
}

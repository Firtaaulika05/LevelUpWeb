<?php

namespace Database\Factories;

use App\Models\Certificate;
use App\Models\MissionSubmission;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Certificate>
 */
class CertificateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'mission_submission_id' => MissionSubmission::factory(),
            'user_id' => fn (array $attributes) => MissionSubmission::query()->find($attributes['mission_submission_id'])?->user_id,
            'mission_id' => fn (array $attributes) => MissionSubmission::query()->find($attributes['mission_submission_id'])?->mission_id,
            'certificate_code' => 'LVL-'.Str::upper(Str::random(10)),
            'title' => fake()->sentence(4),
            'issued_at' => now()->subDays(fake()->numberBetween(0, 30)),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Mission;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Mission>
 */
class MissionFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);
        $difficulty = fake()->randomElement(['mudah', 'sedang', 'sulit']);

        return [
            'category_id' => Category::factory(),
            'creator_id' => User::factory()->state(['role' => 'admin']),
            'title' => Str::headline($title),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 9999),
            'description' => fake()->paragraph(3),
            'umkm_name' => fake()->company(),
            'points' => Mission::pointsForDifficulty($difficulty),
            'difficulty' => $difficulty,
            'complexity_level' => fake()->randomElement(['basic', 'medium', 'advanced']),
            'status' => fake()->randomElement(['draft', 'published', 'archived']),
            'approved_at' => now(),
            'starts_at' => now()->subDays(fake()->numberBetween(1, 10)),
            'ends_at' => now()->addDays(fake()->numberBetween(7, 45)),
        ];
    }
}

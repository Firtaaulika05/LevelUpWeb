<?php

namespace Database\Factories;

use App\Models\Badge;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Badge>
 */
class BadgeFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'user_id' => fake()->optional(0.45)->passthrough(User::factory()),
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'description' => fake()->sentence(12),
            'icon' => fake()->randomElement(['spark', 'star', 'shield', 'bolt']),
            'required_points' => fake()->numberBetween(50, 1000),
            'awarded_at' => fake()->optional(0.45)->dateTimeBetween('-30 days', 'now'),
        ];
    }
}

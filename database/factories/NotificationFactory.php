<?php

namespace Database\Factories;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Notification>
 */
class NotificationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => fake()->randomElement(['info', 'mission', 'review', 'certificate']),
            'title' => fake()->sentence(5),
            'body' => fake()->sentence(12),
            'data' => ['url' => '/dashboard'],
            'read_at' => fake()->optional(0.35)->dateTimeBetween('-14 days', 'now'),
        ];
    }
}

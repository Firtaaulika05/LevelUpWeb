<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\User;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'name' => 'Bronze Contributor',
                'slug' => 'bronze-contributor',
                'description' => 'Diberikan setelah mencapai 250 XP.',
                'icon' => 'bronze',
                'required_points' => 250,
            ],
            [
                'name' => 'Silver Contributor',
                'slug' => 'silver-contributor',
                'description' => 'Diberikan setelah mencapai 1.000 XP.',
                'icon' => 'silver',
                'required_points' => 1000,
            ],
            [
                'name' => 'Gold Contributor',
                'slug' => 'gold-contributor',
                'description' => 'Diberikan setelah mencapai 5.000 XP.',
                'icon' => 'gold',
                'required_points' => 5000,
            ],
            [
                'name' => 'Digital Hero',
                'slug' => 'digital-hero',
                'description' => 'Diberikan setelah mencapai 10.000 XP.',
                'icon' => 'hero',
                'required_points' => 10000,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::query()->updateOrCreate(
                ['user_id' => null, 'slug' => $badge['slug']],
                $badge + ['awarded_at' => null]
            );
        }

        $user = User::query()->where('email', 'mahasiswa@levelup.test')->first();

        if ($user) {
            app(\App\Services\BadgeService::class)->sync($user);
        }
    }
}

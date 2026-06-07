<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\User;

class BadgeService
{
    public const BADGES = [
        ['name' => 'Bronze Contributor', 'slug' => 'bronze-contributor', 'required' => 250, 'icon' => 'bronze'],
        ['name' => 'Silver Contributor', 'slug' => 'silver-contributor', 'required' => 1000, 'icon' => 'silver'],
        ['name' => 'Gold Contributor', 'slug' => 'gold-contributor', 'required' => 5000, 'icon' => 'gold'],
        ['name' => 'Digital Hero', 'slug' => 'digital-hero', 'required' => 10000, 'icon' => 'hero'],
    ];

    public function sync(User $user): ?Badge
    {
        $xp = $user->syncXp();

        $latest = null;

        foreach (self::BADGES as $badge) {
            if ($xp < $badge['required']) {
                continue;
            }

            $latest = Badge::query()->updateOrCreate(
                ['user_id' => $user->id, 'slug' => $badge['slug']],
                [
                    'name' => $badge['name'],
                    'description' => 'Otomatis diberikan setelah mencapai '.number_format($badge['required']).' XP.',
                    'icon' => $badge['icon'],
                    'required_points' => $badge['required'],
                    'awarded_at' => now(),
                ]
            );
        }

        return $latest;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function progress(User $user): array
    {
        $xp = (int) ($user->xp ?? $user->syncXp());

        return collect(self::BADGES)
            ->map(fn (array $badge) => $badge + [
                'completed' => $xp >= $badge['required'],
                'progress' => min(100, (int) round(($xp / $badge['required']) * 100)),
                'remaining' => max(0, $badge['required'] - $xp),
                'current_xp' => $xp,
            ])
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public function summary(User $user): array
    {
        $xp = (int) ($user->xp ?? $user->syncXp());
        $badges = collect($this->progress($user));
        $current = $badges->where('completed', true)->last();
        $next = $badges->firstWhere('completed', false);

        return [
            'total_xp' => $xp,
            'current_level' => $current['name'] ?? 'Starter Contributor',
            'next_badge' => $next,
            'progress_text' => $next
                ? number_format($xp).' / '.number_format($next['required']).' XP menuju '.$next['name']
                : number_format($xp).' XP - semua badge sudah terbuka',
            'progress_percent' => $next ? $next['progress'] : 100,
        ];
    }
}

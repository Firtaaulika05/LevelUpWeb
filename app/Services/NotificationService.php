<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function send(User $user, string $type, string $title, string $body, array $data = []): Notification
    {
        ksort($data);

        $dedupeKey = hash('sha256', implode('|', [
            $user->id,
            $type,
            $title,
            $body,
            json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]));

        return Notification::query()->firstOrCreate([
            'dedupe_key' => $dedupeKey,
        ], [
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'data' => $data,
            'dedupe_key' => $dedupeKey,
            'read_at' => null,
        ]);
    }
}

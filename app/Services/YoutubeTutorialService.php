<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class YoutubeTutorialService
{
    private const API_BASE_URL = 'https://www.googleapis.com/youtube/v3';

    private const RECOMMENDATION_KEYWORDS = [
        'UMKM',
        'bisnis online',
        'digital marketing',
        'branding usaha',
        'strategi pemasaran',
    ];

    public function nibTutorial(): array
    {
        $videoId = (string) config('services.youtube.nib_video_id', 'Gh2IJGcG7_c');

        if ($this->isDemoMode()) {
            return $this->fallback($videoId);
        }

        return Cache::remember('youtube:nib-tutorial:'.$videoId, now()->addHours(6), function () use ($videoId) {
            $apiKey = (string) config('services.youtube.api_key');

            if ($apiKey === '') {
                return $this->fallback($videoId);
            }

            try {
                $response = Http::withoutVerifying()->timeout(6)->get('https://www.googleapis.com/youtube/v3/videos', [
                    'part' => 'snippet',
                    'id' => $videoId,
                    'key' => $apiKey,
                ]);

                if (! $response->ok() || blank($response->json('items.0.snippet'))) {
                    return $this->fallback($videoId);
                }

                $snippet = $response->json('items.0.snippet');
                $thumbnails = $snippet['thumbnails'] ?? [];

                return [
                    'title' => $snippet['title'] ?? 'Cara Daftar NIB UMKM Secara Online',
                    'thumbnail' => $thumbnails['maxres']['url']
                        ?? $thumbnails['high']['url']
                        ?? $thumbnails['medium']['url']
                        ?? "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg",
                    'channel' => $snippet['channelTitle'] ?? 'Channel edukasi OSS/NIB UMKM',
                    'url' => "https://youtu.be/{$videoId}?si=VIrqXjVd96_wTAkF",
                    'is_live' => true,
                ];
            } catch (Throwable) {
                return $this->fallback($videoId);
            }
        });
    }

    private function fallback(string $videoId): array
    {
        return [
            'title' => 'Cara Daftar NIB UMKM Secara Online',
            'thumbnail' => "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg",
            'channel' => 'Channel edukasi OSS/NIB UMKM',
            'url' => "https://youtu.be/{$videoId}?si=VIrqXjVd96_wTAkF",
            'is_live' => false,
        ];
    }

    /**
     * @return array<int, array<string, string|null>>
     */
    public function search(string $keyword, int $maxResults = 10): array
    {
        if ($this->isDemoMode()) {
            return $this->mockSearchResults($keyword);
        }

        $response = $this->get('search', [
            'part' => 'snippet',
            'type' => 'video',
            'q' => $keyword,
            'maxResults' => $maxResults,
        ]);

        return collect($response->json('items', []))
            ->map(fn (array $item): ?array => $this->mapSearchItem($item))
            ->filter()
            ->values()
            ->all();
    }

    public function video(string $videoId): ?array
    {
        if ($this->isDemoMode()) {
            return $this->mapSnippet($videoId, [
                'title' => 'Demo Video UMKM',
                'description' => 'Video demo untuk keperluan presentasi.',
                'channelTitle' => 'LevelUp Demo Channel',
                'publishedAt' => '2024-01-01T00:00:00Z',
            ]);
        }

        $response = $this->get('videos', [
            'part' => 'snippet',
            'id' => $videoId,
            'maxResults' => 1,
        ]);

        $item = $response->json('items.0');

        if (! is_array($item)) {
            return null;
        }

        return $this->mapVideoItem($item);
    }

    /**
     * @return array<int, array<string, string|null>>
     */
    public function recommendations(): array
    {
        $videos = [];

        foreach (self::RECOMMENDATION_KEYWORDS as $keyword) {
            foreach ($this->search($keyword, 3) as $video) {
                $videos[$video['videoId']] = $video;
            }
        }

        return array_values($videos);
    }

    private function get(string $endpoint, array $query): \Illuminate\Http\Client\Response
    {
        $apiKey = (string) config('services.youtube.api_key');

        if ($apiKey === '') {
            throw new RuntimeException('YouTube API key belum dikonfigurasi. Set YOUTUBE_API_KEY di file .env.');
        }

        try {
            $response = Http::withoutVerifying()->timeout(8)->get(self::API_BASE_URL.'/'.$endpoint, $query + [
                'key' => $apiKey,
            ]);
        } catch (Throwable $e) {
            throw new RuntimeException('Koneksi ke YouTube API gagal: '.$e->getMessage());
        }

        if ($response->failed()) {
            $message = $response->json('error.message') ?: 'Request ke YouTube API gagal.';

            throw new RuntimeException($message);
        }

        return $response;
    }

    private function isDemoMode(): bool
    {
        return (bool) env('DEMO_MOCK_EXTERNAL_API', false);
    }

    /**
     * @return array<int, array<string, string|null>>
     */
    private function mockSearchResults(string $keyword): array
    {
        $mockVideos = [
            [
                'videoId' => 'Gh2IJGcG7_c',
                'title' => "Tips Memulai Bisnis UMKM - {$keyword}",
                'description' => 'Panduan lengkap memulai dan mengembangkan bisnis UMKM di era digital.',
                'thumbnail' => 'https://img.youtube.com/vi/Gh2IJGcG7_c/hqdefault.jpg',
                'channelTitle' => 'LevelUp Education',
                'publishedAt' => '2024-03-15T10:00:00Z',
                'videoUrl' => 'https://www.youtube.com/watch?v=Gh2IJGcG7_c',
            ],
            [
                'videoId' => 'dQw4w9WgXcQ',
                'title' => "Strategi Digital Marketing untuk {$keyword}",
                'description' => 'Cara memanfaatkan media sosial untuk promosi bisnis UMKM.',
                'thumbnail' => 'https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg',
                'channelTitle' => 'Digital UMKM Indonesia',
                'publishedAt' => '2024-02-20T08:00:00Z',
                'videoUrl' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'videoId' => 'kJQP7kiw5Fk',
                'title' => "Cara Membuat Brand Identity untuk {$keyword}",
                'description' => 'Tutorial membuat logo dan identitas brand yang profesional untuk UMKM.',
                'thumbnail' => 'https://img.youtube.com/vi/kJQP7kiw5Fk/hqdefault.jpg',
                'channelTitle' => 'Desain UMKM Pro',
                'publishedAt' => '2024-01-10T14:00:00Z',
                'videoUrl' => 'https://www.youtube.com/watch?v=kJQP7kiw5Fk',
            ],
        ];

        return $mockVideos;
    }

    private function mapSearchItem(array $item): ?array
    {
        $videoId = data_get($item, 'id.videoId');

        if (! is_string($videoId) || $videoId === '') {
            return null;
        }

        return $this->mapSnippet($videoId, (array) ($item['snippet'] ?? []));
    }

    private function mapVideoItem(array $item): array
    {
        return $this->mapSnippet((string) $item['id'], (array) ($item['snippet'] ?? []));
    }

    private function mapSnippet(string $videoId, array $snippet): array
    {
        $thumbnails = (array) ($snippet['thumbnails'] ?? []);

        return [
            'videoId' => $videoId,
            'title' => $snippet['title'] ?? null,
            'description' => $snippet['description'] ?? null,
            'thumbnail' => data_get($thumbnails, 'high.url')
                ?? data_get($thumbnails, 'medium.url')
                ?? data_get($thumbnails, 'default.url')
                ?? "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg",
            'channelTitle' => $snippet['channelTitle'] ?? null,
            'publishedAt' => $snippet['publishedAt'] ?? null,
            'videoUrl' => "https://www.youtube.com/watch?v={$videoId}",
        ];
    }
}

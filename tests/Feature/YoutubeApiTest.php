<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class YoutubeApiTest extends TestCase
{
    public function test_youtube_search_returns_normalized_videos(): void
    {
        config(['services.youtube.api_key' => 'youtube-test-key']);

        Http::fake([
            'https://www.googleapis.com/youtube/v3/search*' => Http::response([
                'items' => [
                    [
                        'id' => ['videoId' => 'Gh2IJGcG7_c'],
                        'snippet' => $this->snippet(),
                    ],
                ],
            ]),
        ]);

        $this->getJson('/api/youtube/search?q=UMKM')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.0.videoId', 'Gh2IJGcG7_c')
            ->assertJsonPath('data.0.videoUrl', 'https://www.youtube.com/watch?v=Gh2IJGcG7_c');
    }

    public function test_youtube_video_detail_returns_normalized_video(): void
    {
        config(['services.youtube.api_key' => 'youtube-test-key']);

        Http::fake([
            'https://www.googleapis.com/youtube/v3/videos*' => Http::response([
                'items' => [
                    [
                        'id' => 'Gh2IJGcG7_c',
                        'snippet' => $this->snippet(),
                    ],
                ],
            ]),
        ]);

        $this->getJson('/api/youtube/video/Gh2IJGcG7_c')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.videoId', 'Gh2IJGcG7_c')
            ->assertJsonPath('data.channelTitle', 'LevelUp Channel');
    }

    public function test_youtube_recommendations_returns_unique_videos(): void
    {
        config(['services.youtube.api_key' => 'youtube-test-key']);

        Http::fake([
            'https://www.googleapis.com/youtube/v3/search*' => Http::response([
                'items' => [
                    [
                        'id' => ['videoId' => 'Gh2IJGcG7_c'],
                        'snippet' => $this->snippet(),
                    ],
                ],
            ]),
        ]);

        $this->getJson('/api/youtube/recommendations')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data');
    }

    public function test_youtube_search_requires_query(): void
    {
        $this->getJson('/api/youtube/search')
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Validation error.');
    }

    public function test_youtube_endpoint_reports_missing_api_key(): void
    {
        config(['services.youtube.api_key' => null]);

        $this->getJson('/api/youtube/video/Gh2IJGcG7_c')
            ->assertStatus(502)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'YouTube API key belum dikonfigurasi.');
    }

    private function snippet(): array
    {
        return [
            'title' => 'Belajar UMKM Digital',
            'description' => 'Video edukasi UMKM.',
            'thumbnails' => [
                'high' => [
                    'url' => 'https://i.ytimg.com/vi/Gh2IJGcG7_c/hqdefault.jpg',
                ],
            ],
            'channelTitle' => 'LevelUp Channel',
            'publishedAt' => '2024-01-01T00:00:00Z',
        ];
    }
}

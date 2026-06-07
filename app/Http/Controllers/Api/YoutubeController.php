<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponses;
use App\Http\Controllers\Controller;
use App\Services\YoutubeTutorialService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OAT;
use RuntimeException;

class YoutubeController extends Controller
{
    use ApiResponses;

    public function __construct(private readonly YoutubeTutorialService $youtube)
    {
    }

    #[OAT\Get(
        path: '/api/youtube/search',
        summary: 'Search Video YouTube',
        tags: ['YouTube']
    )]
    #[OAT\Parameter(
        name: 'q',
        description: 'Keyword pencarian video.',
        in: 'query',
        required: true,
        schema: new OAT\Schema(type: 'string', example: 'UMKM')
    )]
    #[OAT\Response(
        response: 200,
        description: 'Daftar video YouTube.',
        content: new OAT\JsonContent(
            type: 'object',
            properties: [
                new OAT\Property(property: 'success', type: 'boolean', example: true),
                new OAT\Property(property: 'message', type: 'string', example: 'Daftar video YouTube.'),
                new OAT\Property(property: 'data', type: 'array', items: new OAT\Items(
                    type: 'object',
                    properties: [
                        new OAT\Property(property: 'videoId', type: 'string', example: 'Gh2IJGcG7_c'),
                        new OAT\Property(property: 'title', type: 'string', example: 'Judul video'),
                        new OAT\Property(property: 'description', type: 'string', example: 'Deskripsi video'),
                        new OAT\Property(property: 'thumbnail', type: 'string', example: 'https://i.ytimg.com/vi/Gh2IJGcG7_c/hqdefault.jpg')
                    ]
                ))
            ]
        )
    )]
    #[OAT\Response(response: 422, description: 'Validation error.')]
    #[OAT\Response(response: 502, description: 'Request ke YouTube API gagal.')]
    public function search(Request $request): JsonResponse
    {
        $validator = Validator::make($request->query(), [
            'q' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        if ($validator->fails()) {
            return $this->error('Validation error.', 422, $validator->errors());
        }

        try {
            return $this->success(
                'Daftar video YouTube.',
                $this->youtube->search((string) $validator->validated()['q'])
            );
        } catch (RuntimeException $exception) {
            return $this->error($exception->getMessage(), 502);
        }
    }

    #[OAT\Get(
        path: '/api/youtube/video/{videoId}',
        summary: 'Detail Video YouTube',
        tags: ['YouTube']
    )]
    #[OAT\Parameter(
        name: 'videoId',
        description: 'ID video YouTube.',
        in: 'path',
        required: true,
        schema: new OAT\Schema(type: 'string', example: 'Gh2IJGcG7_c')
    )]
    #[OAT\Response(response: 200, description: 'Detail video YouTube.')]
    #[OAT\Response(response: 404, description: 'Video tidak ditemukan.')]
    #[OAT\Response(response: 422, description: 'Validation error.')]
    #[OAT\Response(response: 502, description: 'Request ke YouTube API gagal.')]
    public function show(string $videoId): JsonResponse
    {
        $validator = Validator::make(['videoId' => $videoId], [
            'videoId' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]{6,20}$/'],
        ]);

        if ($validator->fails()) {
            return $this->error('Validation error.', 422, $validator->errors());
        }

        try {
            $video = $this->youtube->video($videoId);

            if ($video === null) {
                return $this->error('Video YouTube tidak ditemukan.', 404);
            }

            return $this->success('Detail video YouTube.', $video);
        } catch (RuntimeException $exception) {
            return $this->error($exception->getMessage(), 502);
        }
    }

    #[OAT\Get(
        path: '/api/youtube/recommendations',
        summary: 'Rekomendasi Video Edukasi UMKM',
        tags: ['YouTube']
    )]
    #[OAT\Response(response: 200, description: 'Rekomendasi video edukasi UMKM.')]
    #[OAT\Response(response: 502, description: 'Request ke YouTube API gagal.')]
    public function recommendations(): JsonResponse
    {
        try {
            return $this->success(
                'Rekomendasi video edukasi UMKM.',
                $this->youtube->recommendations()
            );
        } catch (RuntimeException $exception) {
            return $this->error($exception->getMessage(), 502);
        }
    }
}

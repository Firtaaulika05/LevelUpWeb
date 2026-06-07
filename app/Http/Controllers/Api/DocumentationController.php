<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponses;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OAT;

class DocumentationController extends Controller
{
    use ApiResponses;

    #[OAT\Get(
        path: '/api/docs',
        summary: 'Daftar endpoint API LevelUp',
        tags: ['Documentation']
    )]
    #[OAT\Response(
        response: 200,
        description: 'Dokumentasi endpoint API LevelUp.'
    )]
    public function index(): JsonResponse
    {
        return $this->success('Dokumentasi endpoint API LevelUp.', [
            ['method' => 'POST', 'endpoint' => '/api/register', 'auth' => 'public', 'body' => ['name', 'email', 'password', 'password_confirmation', 'role', 'nib', 'province', 'city', 'district']],
            ['method' => 'POST', 'endpoint' => '/api/login', 'auth' => 'public', 'body' => ['email', 'password', 'device_name']],
            ['method' => 'GET', 'endpoint' => '/api/me', 'auth' => 'Bearer token'],
            ['method' => 'POST', 'endpoint' => '/api/logout', 'auth' => 'Bearer token'],
            ['method' => 'GET', 'endpoint' => '/api/missions', 'auth' => 'Bearer token'],
            ['method' => 'POST', 'endpoint' => '/api/missions', 'auth' => 'Bearer token role masyarakat'],
            ['method' => 'POST', 'endpoint' => '/api/missions/{id}/take', 'auth' => 'Bearer token role mahasiswa'],
            ['method' => 'POST', 'endpoint' => '/api/missions/{id}/progress', 'auth' => 'Bearer token role mahasiswa'],
            ['method' => 'POST', 'endpoint' => '/api/missions/{id}/submit', 'auth' => 'Bearer token role mahasiswa'],
            ['method' => 'POST', 'endpoint' => '/api/missions/{id}/review', 'auth' => 'Bearer token role masyarakat/admin'],
            ['method' => 'GET', 'endpoint' => '/api/admin/stats/basic', 'auth' => 'HTTP Basic Auth role admin'],
            ['method' => 'GET', 'endpoint' => '/api/secure-ping', 'auth' => 'X-API-KEY'],
            ['method' => 'GET', 'endpoint' => '/api/youtube/search?q=UMKM', 'auth' => 'public'],
            ['method' => 'GET', 'endpoint' => '/api/youtube/video/Gh2IJGcG7_c', 'auth' => 'public'],
            ['method' => 'GET', 'endpoint' => '/api/youtube/recommendations', 'auth' => 'public'],
        ]);
    }


}

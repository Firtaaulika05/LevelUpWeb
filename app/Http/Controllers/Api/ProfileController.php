<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponses;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ProfileUpdateRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OAT;

class ProfileController extends Controller
{
    use ApiResponses;

    #[OAT\Get(
        path: '/api/profile',
        summary: 'Lihat profil user aktif',
        description: 'Mengambil data profil user yang sedang login menggunakan token JWT.',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]]
    )]
    #[OAT\Response(
        response: 200,
        description: 'Profil user.',
        content: new OAT\JsonContent(
            type: 'object',
            properties: [
                new OAT\Property(property: 'success', type: 'boolean', example: true),
                new OAT\Property(property: 'message', type: 'string', example: 'Profil user.'),
                new OAT\Property(property: 'data', type: 'object', properties: [
                    new OAT\Property(property: 'id', type: 'integer', example: 1),
                    new OAT\Property(property: 'name', type: 'string', example: 'Nama User'),
                    new OAT\Property(property: 'email', type: 'string', example: 'user@example.test'),
                    new OAT\Property(property: 'role', type: 'string', example: 'mahasiswa')
                ])
            ]
        )
    )]
    #[OAT\Response(response: 401, description: 'Token tidak valid atau belum login.')]
    public function show(Request $request): JsonResponse
    {
        return $this->success('Profil user.', new UserResource($request->user()));
    }

    #[OAT\Put(
        path: '/api/profile',
        summary: 'Perbarui profil user aktif',
        description: 'Memperbarui nama dan email profil user yang sedang login.',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]],
        requestBody: new OAT\RequestBody(
            required: true,
            description: 'Data profil yang diperbarui.',
            content: new OAT\JsonContent(
                type: 'object',
                required: ['name', 'email'],
                properties: [
                    new OAT\Property(property: 'name', type: 'string', example: 'Nama Baru'),
                    new OAT\Property(property: 'email', type: 'string', format: 'email', example: 'nama-baru@example.test'),
                ]
            )
        )
    )]
    #[OAT\Response(
        response: 200,
        description: 'Profil berhasil diperbarui.',
        content: new OAT\JsonContent(
            type: 'object',
            properties: [
                new OAT\Property(property: 'success', type: 'boolean', example: true),
                new OAT\Property(property: 'message', type: 'string', example: 'Profil berhasil diperbarui.'),
                new OAT\Property(property: 'data', type: 'object', properties: [
                    new OAT\Property(property: 'id', type: 'integer', example: 1),
                    new OAT\Property(property: 'name', type: 'string', example: 'Nama Baru'),
                    new OAT\Property(property: 'email', type: 'string', example: 'nama-baru@example.test')
                ])
            ]
        )
    )]
    #[OAT\Response(response: 401, description: 'Token tidak valid atau belum login.')]
    #[OAT\Response(response: 422, description: 'Validation error.')]
    public function update(ProfileUpdateRequest $request): JsonResponse
    {
        $request->user()->update($request->validated());

        return $this->success('Profil berhasil diperbarui.', new UserResource($request->user()->refresh()));
    }
}

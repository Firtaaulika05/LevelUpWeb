<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponses;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Mission;
use App\Models\MissionSubmission;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OAT;

class AdminController extends Controller
{
    use ApiResponses;

    #[OAT\Get(
        path: '/api/admin/stats',
        summary: 'Statistik admin',
        description: 'Mengambil ringkasan statistik data aplikasi menggunakan token JWT dan role admin.',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]]
    )]
    #[OAT\Response(response: 200, description: 'Statistik admin.')]
    #[OAT\Response(response: 401, description: 'Unauthorized.')]
    #[OAT\Response(response: 403, description: 'Forbidden.')]
    public function stats(): JsonResponse
    {
        return $this->success('Statistik admin.', [
            'users' => User::query()->count(),
            'mahasiswa' => User::query()->where('role', 'mahasiswa')->count(),
            'umkm' => User::query()->where('role', 'masyarakat')->count(),
            'missions_total' => Mission::query()->count(),
            'missions_pending' => Mission::query()->where('status', 'draft')->count(),
            'missions_open' => Mission::query()->where('status', 'published')->count(),
            'missions_rejected' => Mission::query()->where('status', 'archived')->count(),
            'submissions' => MissionSubmission::query()->count(),
        ]);
    }

    #[OAT\Get(
        path: '/api/admin/users',
        summary: 'Daftar user',
        description: 'Mengambil daftar user terdaftar dengan pagination (10 per halaman).',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]]
    )]
    #[OAT\Parameter(name: 'page', description: 'Nomor halaman.', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', example: 1))]
    #[OAT\Response(
        response: 200,
        description: 'Daftar user berhasil diambil.',
        content: new OAT\JsonContent(
            type: 'object',
            properties: [
                new OAT\Property(property: 'success', type: 'boolean', example: true),
                new OAT\Property(property: 'message', type: 'string', example: 'Daftar user.'),
                new OAT\Property(property: 'data', type: 'array', items: new OAT\Items(
                    type: 'object',
                    properties: [
                        new OAT\Property(property: 'id', type: 'integer', example: 1),
                        new OAT\Property(property: 'name', type: 'string', example: 'Admin LevelUp'),
                        new OAT\Property(property: 'email', type: 'string', example: 'admin@levelup.test'),
                        new OAT\Property(property: 'role', type: 'string', enum: ['admin', 'mahasiswa', 'masyarakat'], example: 'admin'),
                        new OAT\Property(property: 'xp', type: 'integer', example: 0),
                        new OAT\Property(property: 'nib', type: 'string', nullable: true, example: null),
                        new OAT\Property(property: 'province', type: 'string', nullable: true, example: null),
                        new OAT\Property(property: 'city', type: 'string', nullable: true, example: null),
                        new OAT\Property(property: 'district', type: 'string', nullable: true, example: null),
                        new OAT\Property(property: 'status_verification', type: 'string', nullable: true, example: null),
                        new OAT\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-05-17T12:24:49.000000Z'),
                    ]
                ))
            ]
        )
    )]
    #[OAT\Response(response: 401, description: 'Token tidak valid atau belum login.')]
    #[OAT\Response(response: 403, description: 'Forbidden. Role bukan admin.')]
    public function users(): JsonResponse
    {
        return $this->success('Daftar user.', UserResource::collection(User::query()->latest()->paginate(10)));
    }

    #[OAT\Get(
        path: '/api/admin/users/{user}',
        summary: 'Detail user',
        description: 'Mengambil detail data user tertentu.',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]]
    )]
    #[OAT\Parameter(
        name: 'user',
        description: 'ID user.',
        in: 'path',
        required: true,
        schema: new OAT\Schema(type: 'integer', example: 1)
    )]
    #[OAT\Response(
        response: 200,
        description: 'Detail user.',
        content: new OAT\JsonContent(
            type: 'object',
            properties: [
                new OAT\Property(property: 'success', type: 'boolean', example: true),
                new OAT\Property(property: 'message', type: 'string', example: 'Detail user.'),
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
    #[OAT\Response(response: 403, description: 'Forbidden.')]
    #[OAT\Response(response: 404, description: 'User tidak ditemukan.')]
    public function showUser(User $user): JsonResponse
    {
        return $this->success('Detail user.', new UserResource($user));
    }

    #[OAT\Put(
        path: '/api/admin/users/{user}',
        summary: 'Perbarui user',
        description: 'Memperbarui data user oleh admin.',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]],
        requestBody: new OAT\RequestBody(
            required: true,
            description: 'Data user yang diperbarui.',
            content: new OAT\JsonContent(
                type: 'object',
                required: ['name', 'email', 'role'],
                properties: [
                    new OAT\Property(property: 'name', type: 'string', example: 'Nama User'),
                    new OAT\Property(property: 'email', type: 'string', format: 'email', example: 'user@example.test'),
                    new OAT\Property(property: 'role', type: 'string', enum: ['mahasiswa', 'masyarakat', 'admin'], example: 'mahasiswa'),
                    new OAT\Property(property: 'status_verification', type: 'string', enum: ['pending', 'verified', 'rejected'], example: 'verified'),
                ]
            )
        )
    )]
    #[OAT\Response(response: 200, description: 'User berhasil diperbarui.')]
    #[OAT\Response(response: 401, description: 'Token tidak valid atau belum login.')]
    #[OAT\Response(response: 403, description: 'Forbidden.')]
    #[OAT\Response(response: 422, description: 'Validation error.')]
    public function updateUser(Request $request, User $user): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['mahasiswa', 'masyarakat', 'admin'])],
            'status_verification' => ['nullable', Rule::in(['pending', 'verified', 'rejected'])],
        ]);

        if ($validator->fails()) {
            return $this->error('Validation error.', 422, $validator->errors());
        }

        $attributes = $validator->validated();

        if ($attributes['role'] !== 'masyarakat') {
            unset($attributes['status_verification']);
        } else {
            $attributes['status_verification'] ??= 'pending';
        }

        $user->update($attributes);

        return $this->success('User berhasil diperbarui.', new UserResource($user->refresh()));
    }

    #[OAT\Delete(
        path: '/api/admin/users/{user}',
        summary: 'Hapus user',
        description: 'Menghapus user tertentu oleh admin.',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]]
    )]
    #[OAT\Parameter(
        name: 'user',
        description: 'ID user.',
        in: 'path',
        required: true,
        schema: new OAT\Schema(type: 'integer', example: 12)
    )]
    #[OAT\Response(response: 200, description: 'User berhasil dihapus.')]
    #[OAT\Response(response: 401, description: 'Token tidak valid atau belum login.')]
    #[OAT\Response(response: 403, description: 'Forbidden.')]
    #[OAT\Response(response: 422, description: 'Admin tidak dapat menghapus akun sendiri.')]
    public function destroyUser(Request $request, User $user): JsonResponse
    {
        if ($request->user()->id === $user->id) {
            return $this->error('Admin tidak dapat menghapus akun sendiri.', 422);
        }

        $user->delete();

        return $this->success('User berhasil dihapus.');
    }
}

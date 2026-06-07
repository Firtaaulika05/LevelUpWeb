<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponses;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use OpenApi\Attributes as OAT;

class AuthController extends Controller
{
    use ApiResponses;

    #[OAT\Post(
        path: '/api/register',
        summary: 'Register akun baru',
        description: 'Mendaftarkan akun mahasiswa atau masyarakat dan langsung mengembalikan token JWT.',
        tags: ['Authentication'],
        requestBody: new OAT\RequestBody(
            required: true,
            description: 'Data register user baru.',
            content: new OAT\JsonContent(
                type: 'object',
                required: ['name', 'email', 'password', 'password_confirmation', 'role'],
                properties: [
                    new OAT\Property(property: 'name', type: 'string', example: 'API Student'),
                    new OAT\Property(property: 'email', type: 'string', format: 'email', example: 'api-student@example.test'),
                    new OAT\Property(property: 'password', type: 'string', example: 'password'),
                    new OAT\Property(property: 'password_confirmation', type: 'string', example: 'password'),
                    new OAT\Property(property: 'role', type: 'string', enum: ['mahasiswa', 'masyarakat'], example: 'mahasiswa'),
                    new OAT\Property(property: 'nib', type: 'string', example: '1234567890123'),
                    new OAT\Property(property: 'province', type: 'string', example: 'DKI Jakarta'),
                    new OAT\Property(property: 'city', type: 'string', example: 'Jakarta Selatan'),
                    new OAT\Property(property: 'district', type: 'string', example: 'Kebayoran Baru'),
                ]
            )
        )
    )]
    #[OAT\Response(
        response: 201,
        description: 'Register berhasil.',
        content: new OAT\JsonContent(
            type: 'object',
            properties: [
                new OAT\Property(property: 'success', type: 'boolean', example: true),
                new OAT\Property(property: 'message', type: 'string', example: 'Register berhasil.'),
                new OAT\Property(property: 'data', type: 'object', properties: [
                    new OAT\Property(property: 'token', type: 'string', example: 'eyJ0eXAiOi...'),
                    new OAT\Property(property: 'role', type: 'string', example: 'mahasiswa'),
                    new OAT\Property(property: 'user', type: 'object', properties: [
                        new OAT\Property(property: 'id', type: 'integer', example: 1),
                        new OAT\Property(property: 'name', type: 'string', example: 'API Student'),
                        new OAT\Property(property: 'email', type: 'string', example: 'api-student@example.test')
                    ])
                ])
            ]
        )
    )]
    #[OAT\Response(response: 422, description: 'Validation error.')]
    public function register(RegisterRequest $request): JsonResponse
    {
        $attributes = $request->validated();

        if ($attributes['role'] !== 'masyarakat') {
            $attributes['nib'] = null;
            $attributes['province'] = null;
            $attributes['city'] = null;
            $attributes['district'] = null;
        } else {
            $attributes['status_verification'] = 'pending';
        }

        $user = User::query()->create($attributes);
        $token = auth('api')->login($user);

        return $this->success('Register berhasil.', [
            'token' => $token,
            'role' => $user->role,
            'user' => new UserResource($user),
        ], 201);
    }

    #[OAT\Post(
        path: '/api/login',
        summary: 'Login akun',
        description: 'Autentikasi user dan mengembalikan token JWT untuk request berikutnya.',
        tags: ['Authentication'],
        requestBody: new OAT\RequestBody(
            required: true,
            description: 'Credential login.',
            content: new OAT\JsonContent(
                type: 'object',
                required: ['email', 'password'],
                properties: [
                    new OAT\Property(property: 'email', type: 'string', format: 'email', example: 'api-student@example.test'),
                    new OAT\Property(property: 'password', type: 'string', example: 'password'),
                    new OAT\Property(property: 'device_name', type: 'string', example: 'postman'),
                ]
            )
        )
    )]
    #[OAT\Response(
        response: 200,
        description: 'Login berhasil.',
        content: new OAT\JsonContent(
            type: 'object',
            properties: [
                new OAT\Property(property: 'success', type: 'boolean', example: true),
                new OAT\Property(property: 'message', type: 'string', example: 'Login berhasil.'),
                new OAT\Property(property: 'data', type: 'object', properties: [
                    new OAT\Property(property: 'token', type: 'string', example: 'eyJ0eXAiOi...'),
                    new OAT\Property(property: 'role', type: 'string', example: 'mahasiswa'),
                    new OAT\Property(property: 'user', type: 'object', properties: [
                        new OAT\Property(property: 'id', type: 'integer', example: 1),
                        new OAT\Property(property: 'name', type: 'string', example: 'API Student'),
                        new OAT\Property(property: 'email', type: 'string', example: 'api-student@example.test')
                    ])
                ])
            ]
        )
    )]
    #[OAT\Response(response: 401, description: 'Email atau password salah.')]
    #[OAT\Response(response: 422, description: 'Validation error.')]
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');

        if (! $token = auth('api')->attempt($credentials)) {
            return $this->error('Email atau password salah.', 401);
        }

        $user = auth('api')->user();

        return $this->success('Login berhasil.', [
            'token' => $token,
            'role' => $user->role,
            'user' => new UserResource($user),
        ]);
    }

    #[OAT\Post(
        path: '/api/logout',
        summary: 'Logout token aktif',
        description: 'Menghapus token JWT yang sedang dipakai request saat ini.',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]]
    )]
    #[OAT\Response(response: 200, description: 'Logout token berhasil.')]
    #[OAT\Response(response: 401, description: 'Token tidak valid atau belum login.')]
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return $this->success('Logout token berhasil.');
    }

    #[OAT\Get(
        path: '/api/me',
        summary: 'Data user aktif',
        description: 'Mengembalikan profil singkat user yang sedang terautentikasi dengan token JWT.',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]]
    )]
    #[OAT\Response(
        response: 200,
        description: 'Data user aktif.',
        content: new OAT\JsonContent(
            type: 'object',
            properties: [
                new OAT\Property(property: 'success', type: 'boolean', example: true),
                new OAT\Property(property: 'message', type: 'string', example: 'Data user aktif.'),
                new OAT\Property(property: 'data', type: 'object', properties: [
                    new OAT\Property(property: 'id', type: 'integer', example: 1),
                    new OAT\Property(property: 'name', type: 'string', example: 'API Student'),
                    new OAT\Property(property: 'email', type: 'string', example: 'api-student@example.test'),
                    new OAT\Property(property: 'role', type: 'string', example: 'mahasiswa')
                ])
            ]
        )
    )]
    #[OAT\Response(response: 401, description: 'Token tidak valid atau belum login.')]
    public function me(): JsonResponse
    {
        return $this->success('Data user aktif.', new UserResource(auth('api')->user()));
    }

    #[OAT\Post(
        path: '/api/tokens/revoke',
        summary: 'Cabut semua token user',
        description: 'Menghapus seluruh token JWT milik user aktif.',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]]
    )]
    #[OAT\Response(response: 200, description: 'Semua token user berhasil dicabut.')]
    #[OAT\Response(response: 401, description: 'Token tidak valid atau belum login.')]
    public function revoke(): JsonResponse
    {
        auth('api')->invalidate();

        return $this->success('Semua token user berhasil dicabut.');
    }
}

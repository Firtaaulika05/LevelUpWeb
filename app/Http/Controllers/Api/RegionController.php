<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponses;
use App\Http\Controllers\Controller;
use App\Services\EmsifaService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OAT;

class RegionController extends Controller
{
    use ApiResponses;

    public function __construct(private readonly EmsifaService $emsifa)
    {
    }

    #[OAT\Get(
        path: '/api/regions/provinces',
        summary: 'Daftar seluruh provinsi Indonesia',
        description: 'Mengambil data provinsi dari API Emsifa. Jika API tidak tersedia, data fallback statis akan dikembalikan.',
        tags: ['Regions']
    )]
    #[OAT\Response(
        response: 200,
        description: 'Daftar provinsi berhasil diambil.',
        content: new OAT\JsonContent(
            type: 'object',
            properties: [
                new OAT\Property(property: 'success', type: 'boolean', example: true),
                new OAT\Property(property: 'message', type: 'string', example: 'Daftar provinsi.'),
                new OAT\Property(property: 'data', type: 'array', items: new OAT\Items(
                    type: 'object',
                    properties: [
                        new OAT\Property(property: 'id', type: 'string', example: '31'),
                        new OAT\Property(property: 'name', type: 'string', example: 'DKI JAKARTA'),
                    ]
                ))
            ]
        )
    )]
    public function provinces(): JsonResponse
    {
        $data = $this->emsifa->provinces();

        return $this->success('Daftar provinsi.', $data);
    }

    #[OAT\Get(
        path: '/api/regions/cities/{provinceId}',
        summary: 'Daftar kota/kabupaten berdasarkan provinsi',
        description: 'Mengambil data kota/kabupaten dari API Emsifa berdasarkan ID provinsi.',
        tags: ['Regions']
    )]
    #[OAT\Parameter(name: 'provinceId', description: 'ID provinsi (misal: 31 = DKI Jakarta, 32 = Jawa Barat, 35 = Jawa Timur).', in: 'path', required: true, schema: new OAT\Schema(type: 'string', example: '31'))]
    #[OAT\Response(
        response: 200,
        description: 'Daftar kota/kabupaten berhasil diambil.',
        content: new OAT\JsonContent(
            type: 'object',
            properties: [
                new OAT\Property(property: 'success', type: 'boolean', example: true),
                new OAT\Property(property: 'message', type: 'string', example: 'Daftar kota/kabupaten.'),
                new OAT\Property(property: 'data', type: 'array', items: new OAT\Items(
                    type: 'object',
                    properties: [
                        new OAT\Property(property: 'id', type: 'string', example: '3171'),
                        new OAT\Property(property: 'province_id', type: 'string', example: '31'),
                        new OAT\Property(property: 'name', type: 'string', example: 'KOTA JAKARTA PUSAT'),
                    ]
                ))
            ]
        )
    )]
    public function cities(string $provinceId): JsonResponse
    {
        $data = $this->emsifa->cities($provinceId);

        return $this->success('Daftar kota/kabupaten.', $data);
    }

    #[OAT\Get(
        path: '/api/regions/districts/{cityId}',
        summary: 'Daftar kecamatan berdasarkan kota/kabupaten',
        description: 'Mengambil data kecamatan dari API Emsifa berdasarkan ID kota/kabupaten.',
        tags: ['Regions']
    )]
    #[OAT\Parameter(name: 'cityId', description: 'ID kota/kabupaten (misal: 3171 = Jakarta Pusat).', in: 'path', required: true, schema: new OAT\Schema(type: 'string', example: '3171'))]
    #[OAT\Response(
        response: 200,
        description: 'Daftar kecamatan berhasil diambil.',
        content: new OAT\JsonContent(
            type: 'object',
            properties: [
                new OAT\Property(property: 'success', type: 'boolean', example: true),
                new OAT\Property(property: 'message', type: 'string', example: 'Daftar kecamatan.'),
                new OAT\Property(property: 'data', type: 'array', items: new OAT\Items(
                    type: 'object',
                    properties: [
                        new OAT\Property(property: 'id', type: 'string', example: '3171010'),
                        new OAT\Property(property: 'regency_id', type: 'string', example: '3171'),
                        new OAT\Property(property: 'name', type: 'string', example: 'GAMBIR'),
                    ]
                ))
            ]
        )
    )]
    public function districts(string $cityId): JsonResponse
    {
        $data = $this->emsifa->districts($cityId);

        return $this->success('Daftar kecamatan.', $data);
    }
}

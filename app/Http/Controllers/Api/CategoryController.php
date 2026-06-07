<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponses;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use OpenApi\Attributes as OAT;

class CategoryController extends Controller
{
    use ApiResponses;

    #[OAT\Get(path: '/api/categories', summary: 'Daftar kategori', tags: ['Categories'], security: [['bearerAuth' => []]])]
    #[OAT\Response(
        response: 200,
        description: 'Berhasil',
        content: new OAT\JsonContent(
            type: 'object',
            properties: [
                new OAT\Property(property: 'success', type: 'boolean', example: true),
                new OAT\Property(property: 'message', type: 'string', example: 'Daftar kategori.'),
                new OAT\Property(property: 'data', type: 'array', items: new OAT\Items(
                    type: 'object',
                    properties: [
                        new OAT\Property(property: 'id', type: 'integer', example: 1),
                        new OAT\Property(property: 'name', type: 'string', example: 'Desain Grafis'),
                        new OAT\Property(property: 'slug', type: 'string', example: 'desain-grafis'),
                        new OAT\Property(property: 'icon', type: 'string', example: 'DE'),
                        new OAT\Property(property: 'missions_count', type: 'integer', example: 5)
                    ]
                ))
            ]
        )
    )]
    public function index(): JsonResponse
    {
        $categories = Category::query()->withCount('missions')->orderBy('name')->get();

        return $this->success('Daftar kategori.', CategoryResource::collection($categories));
    }

    #[OAT\Post(path: '/api/categories', summary: 'Buat kategori', tags: ['Categories'], security: [['bearerAuth' => []]])]
    #[OAT\Response(response: 201, description: 'Berhasil')]
    public function store(CategoryRequest $request): JsonResponse
    {
        $attributes = $this->normalize($request->validated());
        $category = Category::query()->create($attributes);

        return $this->success('Kategori berhasil dibuat.', new CategoryResource($category), 201);
    }

    #[OAT\Put(path: '/api/categories/{id}', summary: 'Update kategori', tags: ['Categories'], security: [['bearerAuth' => []]])]
    #[OAT\Response(response: 200, description: 'Berhasil')]
    public function update(CategoryRequest $request, Category $category): JsonResponse
    {
        $category->update($this->normalize($request->validated()));

        return $this->success('Kategori berhasil diperbarui.', new CategoryResource($category->refresh()));
    }

    #[OAT\Delete(path: '/api/categories/{id}', summary: 'Hapus kategori', tags: ['Categories'], security: [['bearerAuth' => []]])]
    #[OAT\Response(response: 200, description: 'Berhasil')]
    public function destroy(Category $category): JsonResponse
    {
        if ($category->missions()->exists()) {
            return $this->error('Kategori masih dipakai mission.', 422);
        }

        $category->delete();

        return $this->success('Kategori berhasil dihapus.');
    }

    private function normalize(array $attributes): array
    {
        $attributes['slug'] = Str::slug($attributes['name']);
        $attributes['icon'] = Str::upper($attributes['icon'] ?? Str::substr($attributes['name'], 0, 2));
        $attributes['badge_color'] = $attributes['badge_color'] ?? '#f1f5f9';
        $attributes['text_color'] = $attributes['text_color'] ?? '#334155';

        return $attributes;
    }
}

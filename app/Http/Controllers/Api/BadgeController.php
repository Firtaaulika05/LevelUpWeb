<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponses;
use App\Http\Controllers\Controller;
use App\Http\Resources\BadgeResource;
use App\Models\Badge;
use App\Services\BadgeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OAT;

class BadgeController extends Controller
{
    use ApiResponses;

    #[OAT\Get(path: '/api/badges', summary: 'Daftar badge', tags: ['Badges'], security: [['bearerAuth' => []]])]
    #[OAT\Response(response: 200, description: 'Berhasil')]
    public function index(): JsonResponse
    {
        $badges = Badge::query()->whereNull('user_id')->orderBy('required_points')->get();

        return $this->success('Daftar badge XP.', BadgeResource::collection($badges));
    }

    #[OAT\Get(path: '/api/my-badges', summary: 'Badge saya', tags: ['Badges'], security: [['bearerAuth' => []]])]
    #[OAT\Response(response: 200, description: 'Berhasil')]
    public function mine(Request $request, BadgeService $badgeService): JsonResponse
    {
        $badgeService->sync($request->user());
        $user = $request->user()->refresh();

        return $this->success('Badge user aktif.', [
            'summary' => $badgeService->summary($user),
            'badges' => BadgeResource::collection($user->badges()->orderBy('required_points')->get()),
        ]);
    }
}

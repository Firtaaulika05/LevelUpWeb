<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponses;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Mission;
use App\Models\MissionSubmission;
use App\Models\Review;
use App\Services\BadgeService;
use App\Services\CertificateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OAT;

class ReviewController extends Controller
{
    use ApiResponses;

    #[OAT\Get(path: '/api/reviews', summary: 'Daftar review', tags: ['Reviews'], security: [['bearerAuth' => []]])]
    #[OAT\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request): JsonResponse
    {
        $reviews = Review::query()
            ->with('reviewer')
            ->when($request->user()->role === 'masyarakat', function ($query) use ($request) {
                $missionIds = Mission::query()->where('creator_id', $request->user()->id)->pluck('id');
                $query->whereHas('submission', fn ($query) => $query->whereIn('mission_id', $missionIds));
            })
            ->latest()
            ->paginate((int) $request->query('per_page', 10));

        return $this->success('Daftar review.', ReviewResource::collection($reviews));
    }

    #[OAT\Post(
        path: '/api/reviews',
        summary: 'Buat review',
        description: 'Masyarakat atau Admin memberi review pada hasil submission mahasiswa. Jika status `approved`, XP mahasiswa otomatis bertambah.',
        tags: ['Reviews'],
        security: [['bearerAuth' => []]],
        requestBody: new OAT\RequestBody(
            required: true,
            content: new OAT\JsonContent(
                type: 'object',
                required: ['mission_submission_id', 'status'],
                properties: [
                    new OAT\Property(property: 'mission_submission_id', type: 'integer', example: 1),
                    new OAT\Property(property: 'status', type: 'string', enum: ['approved', 'rejected'], example: 'approved'),
                    new OAT\Property(property: 'rating', type: 'integer', minimum: 1, maximum: 5, example: 5),
                    new OAT\Property(property: 'feedback', type: 'string', example: 'Hasil kerja sangat memuaskan! Logo sesuai dengan identitas UMKM.'),
                ]
            )
        )
    )]
    #[OAT\Response(response: 201, description: 'Review berhasil disimpan.')]
    #[OAT\Response(response: 403, description: 'Forbidden. Hanya masyarakat/admin.')]
    #[OAT\Response(response: 422, description: 'Submission sudah pernah direview.')]
    public function store(ReviewRequest $request, BadgeService $badges, CertificateService $certificates): JsonResponse
    {
        $submission = MissionSubmission::query()->with(['mission', 'user'])->findOrFail($request->integer('mission_submission_id'));
        abort_unless($request->user()->role === 'admin' || $submission->mission?->creator_id === $request->user()->id, 403);
        abort_if(in_array($submission->status, ['approved', 'rejected'], true), 422, 'Submission sudah selesai direview.');

        $attributes = $request->validated();

        $submission->update(['status' => $attributes['status']]);

        $review = Review::query()->updateOrCreate(
            ['mission_submission_id' => $submission->id],
            [
                'reviewer_id' => $request->user()->id,
                'score' => $attributes['status'] === 'approved' ? 100 : null,
                'rating' => $attributes['rating'] ?? ($attributes['status'] === 'approved' ? 5 : null),
                'feedback' => $attributes['feedback'] ?: ($attributes['status'] === 'approved' ? 'Hasil mission disetujui.' : 'Hasil mission perlu diperbaiki.'),
                'status' => $attributes['status'],
                'reviewed_at' => now(),
            ]
        );

        if ($attributes['status'] === 'approved') {
            $latestBadge = $badges->sync($submission->user);
            $certificates->ensureLatest($submission->user->refresh(), $latestBadge?->name);
        }

        return $this->success('Review berhasil disimpan.', new ReviewResource($review->load('reviewer')), 201);
    }

    #[OAT\Post(
        path: '/api/missions/{mission}/review',
        summary: 'Review mission',
        description: 'Cara alternatif untuk review — langsung lewat ID misi. Sistem akan memvalidasi submission milik misi tersebut.',
        tags: ['Reviews'],
        security: [['bearerAuth' => []]],
        requestBody: new OAT\RequestBody(
            required: true,
            content: new OAT\JsonContent(
                type: 'object',
                required: ['mission_submission_id', 'status'],
                properties: [
                    new OAT\Property(property: 'mission_submission_id', type: 'integer', example: 1),
                    new OAT\Property(property: 'status', type: 'string', enum: ['approved', 'rejected'], example: 'approved'),
                    new OAT\Property(property: 'rating', type: 'integer', minimum: 1, maximum: 5, example: 5),
                    new OAT\Property(property: 'feedback', type: 'string', example: 'Hasil kerja sangat memuaskan!'),
                ]
            )
        )
    )]
    #[OAT\Parameter(name: 'mission', description: 'ID mission.', in: 'path', required: true, schema: new OAT\Schema(type: 'integer', example: 1))]
    #[OAT\Response(response: 201, description: 'Review berhasil disimpan.')]
    #[OAT\Response(response: 403, description: 'Forbidden. Hanya masyarakat (creator misi) atau admin.')]
    #[OAT\Response(response: 422, description: 'Submission bukan milik misi ini.')]
    public function reviewMission(ReviewRequest $request, Mission $mission, BadgeService $badges, CertificateService $certificates): JsonResponse
    {
        abort_unless($request->user()->role === 'admin' || $mission->creator_id === $request->user()->id, 403);
        abort_unless((int) MissionSubmission::query()->whereKey($request->integer('mission_submission_id'))->value('mission_id') === $mission->id, 422);

        return $this->store($request, $badges, $certificates);
    }
}

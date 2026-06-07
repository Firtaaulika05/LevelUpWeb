<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ApiResponses;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\MissionRequest;
use App\Http\Requests\Api\ProgressRequest;
use App\Http\Requests\Api\SubmitMissionRequest;
use App\Http\Resources\MissionResource;
use App\Models\Mission;
use App\Models\MissionSubmission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use OpenApi\Attributes as OAT;

class MissionController extends Controller
{
    use ApiResponses;

    #[OAT\Get(path: '/api/missions', summary: 'Daftar mission', tags: ['Missions'], security: [['bearerAuth' => []]])]
    #[OAT\Parameter(name: 'status', description: 'Filter by status (e.g. published, draft, archived)', in: 'query', required: false, schema: new OAT\Schema(type: 'string', example: 'published'))]
    #[OAT\Parameter(name: 'category_id', description: 'Filter by category ID', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', example: 1))]
    #[OAT\Parameter(name: 'per_page', description: 'Items per page', in: 'query', required: false, schema: new OAT\Schema(type: 'integer', example: 10))]
    #[OAT\Response(
        response: 200,
        description: 'Berhasil',
        content: new OAT\JsonContent(
            type: 'object',
            properties: [
                new OAT\Property(property: 'success', type: 'boolean', example: true),
                new OAT\Property(property: 'message', type: 'string', example: 'Daftar mission.'),
                new OAT\Property(property: 'data', type: 'array', items: new OAT\Items(
                    type: 'object',
                    properties: [
                        new OAT\Property(property: 'id', type: 'integer', example: 1),
                        new OAT\Property(property: 'title', type: 'string', example: 'Bantu Buat Logo UMKM')
                    ]
                ))
            ]
        )
    )]
    public function index(Request $request): JsonResponse
    {
        $query = Mission::query()->with(['category', 'creator'])->withCount('submissions');

        if ($request->user()->role === 'mahasiswa') {
            $query->where('status', 'published')->doesntHave('submissions');
        } elseif ($request->user()->role === 'masyarakat') {
            $query->where('creator_id', $request->user()->id);
        }

        $missions = $query
            ->when($request->query('status'), fn ($query, $status) => $query->where('status', $status))
            ->when($request->query('category_id'), fn ($query, $category) => $query->where('category_id', $category))
            ->latest()
            ->paginate((int) $request->query('per_page', 10));

        return $this->success('Daftar mission.', MissionResource::collection($missions));
    }

    #[OAT\Get(path: '/api/missions/{id}', summary: 'Detail mission', tags: ['Missions'], security: [['bearerAuth' => []]])]
    #[OAT\Response(response: 200, description: 'Berhasil')]
    public function show(Request $request, Mission $mission): JsonResponse
    {
        $mission->load(['category', 'creator'])->loadCount('submissions');

        $allowed = $request->user()->role === 'admin'
            || $mission->creator_id === $request->user()->id
            || $mission->status === 'published'
            || $mission->submissions()->where('user_id', $request->user()->id)->exists();

        abort_unless($allowed, 403);

        return $this->success('Detail mission.', new MissionResource($mission));
    }

    #[OAT\Post(
        path: '/api/missions',
        summary: 'Buat mission baru',
        description: 'Membuat misi baru. Hanya bisa dilakukan oleh role **masyarakat**. Status misi akan otomatis menjadi `draft` dan menunggu persetujuan admin.',
        tags: ['Missions'],
        security: [['bearerAuth' => []]],
        requestBody: new OAT\RequestBody(
            required: true,
            description: 'Data misi yang akan dibuat.',
            content: new OAT\JsonContent(
                type: 'object',
                required: ['title', 'description', 'category_id', 'difficulty', 'umkm_name'],
                properties: [
                    new OAT\Property(property: 'title', type: 'string', example: 'Bantu Desain Logo UMKM Kami'),
                    new OAT\Property(property: 'description', type: 'string', example: 'Kami membutuhkan desain logo sederhana yang mencerminkan identitas UMKM kuliner kami.'),
                    new OAT\Property(property: 'category_id', type: 'integer', example: 1),
                    new OAT\Property(property: 'difficulty', type: 'string', enum: ['mudah', 'sedang', 'sulit'], example: 'mudah'),
                    new OAT\Property(property: 'umkm_name', type: 'string', example: 'Toko Kuliner Bu Sari'),
                    new OAT\Property(property: 'ends_at', type: 'string', format: 'date-time', example: '2026-12-31 23:59:59'),
                ]
            )
        )
    )]
    #[OAT\Response(
        response: 201,
        description: 'Mission berhasil dibuat.',
        content: new OAT\JsonContent(
            type: 'object',
            properties: [
                new OAT\Property(property: 'success', type: 'boolean', example: true),
                new OAT\Property(property: 'message', type: 'string', example: 'Mission berhasil dibuat dan menunggu validasi admin.'),
                new OAT\Property(property: 'data', type: 'object', properties: [
                    new OAT\Property(property: 'id', type: 'integer', example: 6),
                    new OAT\Property(property: 'title', type: 'string', example: 'Bantu Desain Logo UMKM Kami'),
                    new OAT\Property(property: 'status', type: 'string', example: 'draft'),
                    new OAT\Property(property: 'difficulty', type: 'string', example: 'mudah'),
                    new OAT\Property(property: 'points', type: 'integer', example: 50),
                ])
            ]
        )
    )]
    #[OAT\Response(response: 403, description: 'Forbidden. Role bukan masyarakat.')]
    #[OAT\Response(response: 422, description: 'Validation error.')]
    public function store(MissionRequest $request): JsonResponse
    {
        abort_unless($request->user()->role === 'masyarakat', 403);

        $attributes = $this->payload($request->validated());
        $attributes['creator_id'] = $request->user()->id;
        $attributes['slug'] = $this->uniqueSlug($attributes['title']);
        $attributes['status'] = 'draft';
        $attributes['starts_at'] = now();

        $mission = Mission::query()->create($attributes)->load(['category', 'creator'])->loadCount('submissions');

        return $this->success('Mission berhasil dibuat dan menunggu validasi admin.', new MissionResource($mission), 201);
    }

    #[OAT\Put(
        path: '/api/missions/{id}',
        summary: 'Update mission',
        description: 'Memperbarui data misi. Admin bisa update semua misi. Masyarakat hanya bisa update misi miliknya yang berstatus draft atau archived.',
        tags: ['Missions'],
        security: [['bearerAuth' => []]],
        requestBody: new OAT\RequestBody(
            required: true,
            content: new OAT\JsonContent(
                type: 'object',
                required: ['title', 'description', 'category_id', 'difficulty', 'umkm_name'],
                properties: [
                    new OAT\Property(property: 'title', type: 'string', example: 'Bantu Desain Logo UMKM Kami (Diperbarui)'),
                    new OAT\Property(property: 'description', type: 'string', example: 'Deskripsi misi yang diperbarui.'),
                    new OAT\Property(property: 'category_id', type: 'integer', example: 1),
                    new OAT\Property(property: 'difficulty', type: 'string', enum: ['mudah', 'sedang', 'sulit'], example: 'sedang'),
                    new OAT\Property(property: 'umkm_name', type: 'string', example: 'Toko Kuliner Bu Sari'),
                    new OAT\Property(property: 'ends_at', type: 'string', format: 'date-time', example: '2026-12-31 23:59:59'),
                ]
            )
        )
    )]
    #[OAT\Parameter(name: 'id', description: 'ID mission.', in: 'path', required: true, schema: new OAT\Schema(type: 'integer', example: 1))]
    #[OAT\Response(response: 200, description: 'Mission berhasil diperbarui.')]
    #[OAT\Response(response: 403, description: 'Forbidden.')]
    #[OAT\Response(response: 422, description: 'Validation error.')]
    public function update(MissionRequest $request, Mission $mission): JsonResponse
    {
        abort_unless($request->user()->role === 'admin' || $mission->creator_id === $request->user()->id, 403);
        abort_if($request->user()->role !== 'admin' && ! in_array($mission->status, ['draft', 'archived'], true), 403);

        $attributes = $this->payload($request->validated());

        if ($request->user()->role !== 'admin') {
            $attributes['status'] = 'draft';
            $attributes['rejection_reason'] = null;
            $attributes['approved_at'] = null;
        }

        if ($mission->title !== $attributes['title']) {
            $attributes['slug'] = $this->uniqueSlug($attributes['title'], $mission->id);
        }

        $mission->update($attributes);
        $mission->load(['category', 'creator'])->loadCount('submissions');

        return $this->success('Mission berhasil diperbarui.', new MissionResource($mission));
    }

    #[OAT\Delete(path: '/api/missions/{id}', summary: 'Hapus mission', tags: ['Missions'], security: [['bearerAuth' => []]])]
    #[OAT\Parameter(name: 'id', description: 'ID mission.', in: 'path', required: true, schema: new OAT\Schema(type: 'integer', example: 1))]
    #[OAT\Response(response: 200, description: 'Mission berhasil dihapus.')]
    #[OAT\Response(response: 403, description: 'Forbidden. Role bukan admin.')]
    #[OAT\Response(response: 404, description: 'Mission tidak ditemukan.')]
    public function destroy(Request $request, Mission $mission): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403);
        $mission->delete();

        return $this->success('Mission berhasil dihapus.');
    }

    #[OAT\Post(path: '/api/missions/{id}/approve', summary: 'Setujui mission', description: 'Approve misi dari status draft menjadi published. Hanya admin.', tags: ['Missions'], security: [['bearerAuth' => []]])]
    #[OAT\Parameter(name: 'id', description: 'ID mission yang berstatus draft.', in: 'path', required: true, schema: new OAT\Schema(type: 'integer', example: 3))]
    #[OAT\Response(response: 200, description: 'Mission berhasil disetujui.')]
    #[OAT\Response(response: 403, description: 'Forbidden. Role bukan admin.')]
    #[OAT\Response(response: 404, description: 'Mission tidak ditemukan atau bukan draft.')]
    public function approve(Request $request, Mission $mission): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403);
        abort_unless($mission->status === 'draft', 404);

        $mission->update(['status' => 'published', 'approved_at' => now(), 'rejection_reason' => null]);

        return $this->success('Mission berhasil disetujui.', new MissionResource($mission->load(['category', 'creator'])->loadCount('submissions')));
    }

    #[OAT\Post(
        path: '/api/missions/{id}/reject',
        summary: 'Tolak mission',
        description: 'Tolak misi dari status draft menjadi archived. Hanya admin. Wajib menyertakan alasan penolakan.',
        tags: ['Missions'],
        security: [['bearerAuth' => []]],
        requestBody: new OAT\RequestBody(
            required: true,
            content: new OAT\JsonContent(
                type: 'object',
                required: ['rejection_reason'],
                properties: [
                    new OAT\Property(property: 'rejection_reason', type: 'string', example: 'Deskripsi misi kurang jelas dan tidak memenuhi persyaratan minimal konten.'),
                ]
            )
        )
    )]
    #[OAT\Parameter(name: 'id', description: 'ID mission yang berstatus draft.', in: 'path', required: true, schema: new OAT\Schema(type: 'integer', example: 3))]
    #[OAT\Response(response: 200, description: 'Mission berhasil ditolak.')]
    #[OAT\Response(response: 403, description: 'Forbidden. Role bukan admin.')]
    #[OAT\Response(response: 422, description: 'Validation error (rejection_reason wajib).')]
    public function reject(Request $request, Mission $mission): JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403);
        abort_unless($mission->status === 'draft', 404);

        $attributes = $request->validate(['rejection_reason' => ['required', 'string', 'max:1000']]);
        $mission->update(['status' => 'archived', 'rejection_reason' => $attributes['rejection_reason']]);

        return $this->success('Mission berhasil ditolak.', new MissionResource($mission->load(['category', 'creator'])->loadCount('submissions')));
    }

    #[OAT\Post(path: '/api/missions/{id}/take', summary: 'Ambil mission', description: 'Mahasiswa mengambil misi yang berstatus published untuk dikerjakan.', tags: ['Missions'], security: [['bearerAuth' => []]])]
    #[OAT\Parameter(name: 'id', description: 'ID mission yang berstatus published.', in: 'path', required: true, schema: new OAT\Schema(type: 'integer', example: 1))]
    #[OAT\Response(response: 200, description: 'Mission berhasil diambil.')]
    #[OAT\Response(response: 403, description: 'Forbidden. Role bukan mahasiswa.')]
    #[OAT\Response(response: 422, description: 'Mission sudah diambil mahasiswa lain.')]
    public function take(Request $request, Mission $mission): JsonResponse
    {
        abort_unless($request->user()->role === 'mahasiswa', 403);
        abort_unless($mission->status === 'published', 404);

        $submission = DB::transaction(function () use ($request, $mission) {
            $lockedMission = Mission::query()->whereKey($mission->id)->lockForUpdate()->firstOrFail();
            $existing = MissionSubmission::query()->where('mission_id', $lockedMission->id)->lockForUpdate()->first();

            if ($existing) {
                abort_unless($existing->user_id === $request->user()->id, 422, 'Mission sudah diambil mahasiswa lain.');
                return $existing;
            }

            return MissionSubmission::query()->create([
                'mission_id' => $lockedMission->id,
                'user_id' => $request->user()->id,
                'content' => 'Mission diambil via API oleh '.$request->user()->name.'.',
                'status' => 'submitted',
                'progress_percent' => 0,
                'submitted_at' => now(),
            ]);
        });

        return $this->success('Mission berhasil diambil.', ['submission_id' => $submission->id]);
    }

    #[OAT\Post(
        path: '/api/missions/{id}/progress',
        summary: 'Update progress mission',
        description: 'Mahasiswa memperbarui persentase progress pengerjaan misi. Nilai progress harus salah satu dari: 0, 25, 50, 75, atau 100.',
        tags: ['Missions'],
        security: [['bearerAuth' => []]],
        requestBody: new OAT\RequestBody(
            required: true,
            content: new OAT\JsonContent(
                type: 'object',
                required: ['progress_percent'],
                properties: [
                    new OAT\Property(property: 'progress_percent', type: 'integer', enum: [0, 25, 50, 75, 100], example: 75),
                    new OAT\Property(property: 'progress_note', type: 'string', example: 'Sudah selesai 75%, tinggal finishing dan review.'),
                ]
            )
        )
    )]
    #[OAT\Parameter(name: 'id', description: 'ID mission.', in: 'path', required: true, schema: new OAT\Schema(type: 'integer', example: 1))]
    #[OAT\Response(response: 200, description: 'Progress mission berhasil diperbarui.')]
    #[OAT\Response(response: 403, description: 'Forbidden. Role bukan mahasiswa.')]
    #[OAT\Response(response: 422, description: 'Progress tidak dapat diubah setelah submit hasil.')]
    public function progress(ProgressRequest $request, Mission $mission): JsonResponse
    {
        $submission = MissionSubmission::query()
            ->where('mission_id', $mission->id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        abort_if(in_array($submission->status, ['approved', 'reviewed'], true), 422, 'Progress tidak dapat diubah setelah submit hasil.');

        $submission->update($request->validated() + ['progress_updated_at' => now()]);

        return $this->success('Progress mission berhasil diperbarui.', $submission->only(['id', 'progress_percent', 'progress_note', 'status']));
    }

    #[OAT\Post(
        path: '/api/missions/{id}/submit',
        summary: 'Submit hasil mission',
        description: 'Mahasiswa mengirimkan hasil pengerjaan misi. Wajib mengisi minimal satu dari: `project_url` atau `notes`.',
        tags: ['Missions'],
        security: [['bearerAuth' => []]],
        requestBody: new OAT\RequestBody(
            required: true,
            content: new OAT\JsonContent(
                type: 'object',
                properties: [
                    new OAT\Property(property: 'project_url', type: 'string', format: 'url', example: 'https://github.com/mahasiswa/hasil-misi'),
                    new OAT\Property(property: 'notes', type: 'string', example: 'Desain logo sudah selesai dan siap untuk direview oleh UMKM.'),
                ]
            )
        )
    )]
    #[OAT\Parameter(name: 'id', description: 'ID mission.', in: 'path', required: true, schema: new OAT\Schema(type: 'integer', example: 1))]
    #[OAT\Response(response: 200, description: 'Hasil mission berhasil dikirim.')]
    #[OAT\Response(response: 403, description: 'Forbidden. Role bukan mahasiswa.')]
    #[OAT\Response(response: 422, description: 'Isi minimal satu: project_url atau notes.')]
    public function submit(SubmitMissionRequest $request, Mission $mission): JsonResponse
    {
        $attributes = $request->validated();
        $submission = MissionSubmission::query()
            ->where('mission_id', $mission->id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        if (! $request->hasFile('result_file') && blank($attributes['project_url'] ?? null) && blank($attributes['notes'] ?? null)) {
            return $this->error('Isi minimal satu: file, project_url, atau notes.', 422);
        }

        if ($request->hasFile('result_file')) {
            $file = $request->file('result_file');
            $attributes['attachment_url'] = $file->store('mission-results', 'public');
            $attributes['attachment_name'] = $file->getClientOriginalName();
        }

        $submission->update([
            'content' => $attributes['notes'] ?? $submission->content,
            'attachment_url' => $attributes['attachment_url'] ?? $submission->attachment_url,
            'attachment_name' => $attributes['attachment_name'] ?? $submission->attachment_name,
            'project_url' => $attributes['project_url'] ?? $submission->project_url,
            'notes' => $attributes['notes'] ?? $submission->notes,
            'progress_percent' => 100,
            'progress_note' => $attributes['notes'] ?? $submission->progress_note,
            'progress_updated_at' => now(),
            'status' => 'reviewed',
            'completed_at' => now(),
        ]);

        return $this->success('Hasil mission berhasil dikirim.', $submission->only(['id', 'status', 'project_url', 'notes']));
    }

    private function payload(array $attributes): array
    {
        $attributes['points'] = Mission::pointsForDifficulty($attributes['difficulty']);
        $attributes['complexity_level'] = match ($attributes['difficulty']) {
            'sulit' => 'advanced',
            'sedang' => 'medium',
            default => 'basic',
        };

        return $attributes;
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 2;

        while (Mission::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }

        return $slug;
    }
}

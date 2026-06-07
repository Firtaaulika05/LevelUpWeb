<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Mission;
use App\Models\MissionSubmission;
use App\Models\Review;
use App\Services\BadgeService;
use App\Services\CertificateService;
use App\Services\NotificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UmkmDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $missions = Mission::query()
            ->withCount('submissions')
            ->where('creator_id', $request->user()->id)
            ->latest()
            ->get();

        $missionIds = $missions->pluck('id');
        $submissions = MissionSubmission::query()
            ->whereIn('mission_id', $missionIds)
            ->get();

        return view('umkm.dashboard', [
            'title' => 'Dashboard UMKM',
            'missions' => $missions->where('status', '!=', 'archived')->take(5),
            'stats' => [
                'missions' => $missions->count(),
                'active' => $missions->where('status', 'published')->count(),
                'rejected' => $missions->where('status', 'archived')->count(),
                'submissions' => $submissions->count(),
                'waiting_reviews' => $submissions->where('status', 'submitted')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('umkm.create-mission', [
            'title' => 'Buat Mission Baru',
            'mission' => new Mission(),
            'categories' => $this->orderedCategories(),
            'action' => route('umkm.missions.store'),
            'method' => 'POST',
            'cancelRoute' => route('masyarakat.dashboard'),
            'submitLabel' => 'Kirim ke Admin',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $attributes = $this->validatedMission($request);

        $attributes['creator_id'] = $request->user()->id;
        $attributes['slug'] = $this->uniqueSlug($attributes['title']);
        $attributes['points'] = Mission::pointsForDifficulty($attributes['difficulty']);
        $attributes['status'] = 'draft';
        $attributes['complexity_level'] = $this->complexityLevel($attributes['difficulty']);
        $attributes['starts_at'] = now();

        Mission::query()->create($attributes);

        return redirect()->route('umkm.history')->with('status', 'Mission berhasil dibuat dan menunggu validasi admin.');
    }

    public function rejected(Request $request): View
    {
        return view('umkm.rejected-missions', [
            'title' => 'Mission Ditolak',
            'missions' => Mission::query()
                ->with('category')
                ->where('creator_id', $request->user()->id)
                ->where('status', 'archived')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function edit(Request $request, Mission $mission): View
    {
        abort_unless($mission->creator_id === $request->user()->id, 403);
        abort_unless(in_array($mission->status, ['draft', 'archived'], true), 403);

        return view('umkm.create-mission', [
            'title' => $mission->status === 'archived' ? 'Perbaiki Mission' : 'Edit Mission',
            'mission' => $mission,
            'categories' => $this->orderedCategories(),
            'action' => route('umkm.missions.update', $mission),
            'method' => 'PUT',
            'cancelRoute' => $mission->status === 'archived' ? route('umkm.missions.rejected') : route('umkm.history'),
            'submitLabel' => 'Submit Ulang',
        ]);
    }

    public function update(Request $request, Mission $mission): RedirectResponse
    {
        abort_unless($mission->creator_id === $request->user()->id, 403);
        abort_unless(in_array($mission->status, ['draft', 'archived'], true), 403);

        $attributes = $this->validatedMission($request);
        $attributes['points'] = Mission::pointsForDifficulty($attributes['difficulty']);
        $attributes['status'] = 'draft';
        $attributes['rejection_reason'] = null;
        $attributes['approved_at'] = null;
        $attributes['starts_at'] = now();
        $attributes['complexity_level'] = $this->complexityLevel($attributes['difficulty']);

        if ($mission->title !== $attributes['title']) {
            $attributes['slug'] = $this->uniqueSlug($attributes['title'], $mission->id);
        }

        $mission->update($attributes);

        return redirect()->route('umkm.history')->with('status', 'Mission berhasil diperbaiki dan dikirim ulang ke admin.');
    }

    public function progress(Request $request): View
    {
        $missions = Mission::query()
            ->with(['category', 'submissions.user'])
            ->withCount([
                'submissions',
                'submissions as approved_submissions_count' => fn ($query) => $query->where('status', 'approved'),
                'submissions as waiting_submissions_count' => fn ($query) => $query->where('status', 'reviewed'),
            ])
            ->where('creator_id', $request->user()->id)
            ->where('status', '!=', 'archived')
            ->latest()
            ->get();

        return view('umkm.progress', [
            'title' => 'Progress Mission',
            'missions' => $missions,
        ]);
    }

    public function history(Request $request): View
    {
        return view('umkm.history', [
            'title' => 'Riwayat Mission',
            'missions' => Mission::query()
                ->with('category')
                ->withCount('submissions')
                ->where('creator_id', $request->user()->id)
                ->latest()
                ->paginate(10),
        ]);
    }

    public function reviews(Request $request): View
    {
        $missionIds = Mission::query()
            ->where('creator_id', $request->user()->id)
            ->pluck('id');

        return view('umkm.reviews', [
            'title' => 'Review Mahasiswa',
            'submissions' => MissionSubmission::query()
                ->with(['mission', 'user', 'reviews'])
                ->whereIn('mission_id', $missionIds)
                ->whereIn('status', ['reviewed', 'approved', 'rejected'])
                ->latest('submitted_at')
                ->paginate(10),
        ]);
    }

    public function reviewSubmission(Request $request, MissionSubmission $submission, BadgeService $badges, CertificateService $certificates, NotificationService $notifications): RedirectResponse
    {
        abort_unless($submission->mission?->creator_id === $request->user()->id, 403);

        $attributes = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'feedback' => ['nullable', 'string', 'max:1000'],
        ]);

        abort_if(in_array($submission->status, ['approved', 'rejected'], true), 422, 'Submission sudah selesai direview.');

        $submission->update([
            'status' => $attributes['status'],
        ]);

        Review::query()->updateOrCreate(
            ['mission_submission_id' => $submission->id],
            [
                'reviewer_id' => $request->user()->id,
                'score' => $attributes['status'] === 'approved' ? 100 : null,
                'rating' => $attributes['rating'] ?? ($attributes['status'] === 'approved' ? 5 : null),
                'feedback' => $attributes['feedback'] ?: ($attributes['status'] === 'approved' ? 'Bagus, mission disetujui.' : 'Mission perlu diperbaiki.'),
                'status' => $attributes['status'],
                'reviewed_at' => now(),
            ]
        );

        $message = $attributes['status'] === 'approved' ? 'Mission selesai dan masuk portfolio.' : 'Mission perlu diperbaiki.';
        $notifications->send($submission->user, 'review', 'Review masuk', $message, ['submission_id' => $submission->id]);

        if ($attributes['status'] === 'approved') {
            $latestBadge = $badges->sync($submission->user);
            $submission->user->refresh();
            $certificate = $certificates->ensureLatest($submission->user, $latestBadge?->name);

            if ($latestBadge) {
                $notifications->send($submission->user, 'badge', 'Badge baru', 'Anda mendapatkan badge '.$latestBadge->name.'.', ['badge_id' => $latestBadge->id]);
            }

            $notifications->send($submission->user, 'certificate', 'Sertifikat tersedia', 'Sertifikat kontribusi sudah dapat diunduh.', ['certificate_id' => $certificate->id]);
        }

        return back()->with('status', 'Review mahasiswa berhasil disimpan.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedMission(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'umkm_name' => ['required', 'string', 'max:255'],
            'difficulty' => ['required', Rule::in(['mudah', 'sedang', 'sulit'])],
            'ends_at' => ['nullable', 'date', 'after_or_equal:today'],
        ]);
    }

    private function complexityLevel(string $difficulty): string
    {
        return match ($difficulty) {
            'sulit' => 'advanced',
            'sedang' => 'medium',
            default => 'basic',
        };
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 2;

        while (Mission::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function orderedCategories()
    {
        return Category::query()
            ->orderByRaw("CASE slug WHEN 'design' THEN 1 WHEN 'social-media' THEN 2 WHEN 'website-technology' THEN 3 WHEN 'business-ideas' THEN 4 WHEN 'data-administration' THEN 5 WHEN 'education-training' THEN 6 ELSE 99 END")
            ->orderBy('name')
            ->get();
    }
}

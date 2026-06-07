<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Mission;
use App\Models\MissionSubmission;
use App\Repositories\Contracts\MissionRepositoryInterface;
use App\Services\NotificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MissionController extends Controller
{
    public function index(Request $request, MissionRepositoryInterface $missions): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'difficulty' => ['nullable', Rule::in(['mudah', 'sedang', 'sulit'])],
        ]);

        $userSubmissionByMission = MissionSubmission::query()
            ->where('user_id', $request->user()->id)
            ->get()
            ->keyBy('mission_id');

        return view('missions.index', [
            'title' => 'Explore Mission',
            'missions' => $missions->publishedForExplore($filters),
            'categories' => $this->orderedCategories(),
            'filters' => $filters,
            'userSubmissionByMission' => $userSubmissionByMission,
        ]);
    }

    public function mine(Request $request): View
    {
        return view('missions.mine', [
            'title' => 'Mission Saya',
            'submissions' => MissionSubmission::query()
                ->with(['mission.category', 'reviews'])
                ->where('user_id', $request->user()->id)
                ->latest()
                ->paginate(10),
        ]);
    }

    public function show(Request $request, Mission $mission): View
    {
        $mission->load(['category', 'creator'])->loadCount('submissions');

        $submission = MissionSubmission::query()
            ->where('mission_id', $mission->id)
            ->where('user_id', $request->user()->id)
            ->first();

        abort_unless($mission->status === 'published' || $submission, 404);

        return view('missions.show', [
            'title' => $mission->title,
            'mission' => $mission,
            'submission' => $submission,
            'isTakenByOther' => ! $submission && $mission->submissions_count > 0,
        ]);
    }

    public function take(Request $request, Mission $mission, NotificationService $notifications): RedirectResponse
    {
        abort_unless($mission->status === 'published', 404);

        $submission = DB::transaction(function () use ($mission, $request) {
            $lockedMission = Mission::query()->whereKey($mission->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedMission->status === 'published', 404);

            $existing = MissionSubmission::query()
                ->where('mission_id', $lockedMission->id)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                abort_unless($existing->user_id === $request->user()->id, 422, 'Mission ini sudah diambil mahasiswa lain.');

                return $existing;
            }

            return MissionSubmission::query()->create([
                'mission_id' => $lockedMission->id,
                'user_id' => $request->user()->id,
                'content' => 'Mission diambil oleh '.$request->user()->name.'.',
                'status' => 'submitted',
                'progress_percent' => 0,
                'submitted_at' => now(),
            ]);
        });

        if ($submission->wasRecentlyCreated && $mission->creator) {
            $notifications->send($mission->creator, 'mission', 'Mission diambil', $request->user()->name.' mengambil mission '.$mission->title.'.', ['mission_id' => $mission->id]);
        }

        return redirect()
            ->route('missions.show', $mission)
            ->with('status', 'Mission berhasil diambil.');
    }

    public function edit(Mission $mission): View
    {
        return view('missions.manage.form', [
            'title' => 'Edit Mission',
            'mission' => $mission,
            'categories' => $this->orderedCategories(),
            'action' => route('missions.update', $mission),
            'method' => 'PUT',
            'cancelRoute' => route('admin.missions.validation'),
        ]);
    }

    public function update(Request $request, Mission $mission): RedirectResponse
    {
        $attributes = $this->validatedMission($request);
        $attributes['points'] = Mission::pointsForDifficulty($attributes['difficulty']);

        if ($mission->title !== $attributes['title']) {
            $attributes['slug'] = $this->uniqueSlug($attributes['title'], $mission->id);
        }

        $mission->update($attributes);

        return redirect()->route('admin.missions.validation')->with('status', 'Mission berhasil diperbarui.');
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
            'complexity_level' => ['nullable', Rule::in(['basic', 'medium', 'advanced'])],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]) + ['complexity_level' => 'basic'];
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

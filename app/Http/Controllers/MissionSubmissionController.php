<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\MissionSubmission;
use App\Services\NotificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MissionSubmissionController extends Controller
{
    public function create(Request $request, Mission $mission): View
    {
        abort_unless($mission->status === 'published', 404);

        $existing = MissionSubmission::query()
            ->where('mission_id', $mission->id)
            ->first();
        abort_unless(! $existing || $existing->user_id === $request->user()->id, 422, 'Mission ini sudah diambil mahasiswa lain.');

        $submission = MissionSubmission::query()->firstOrCreate(
            ['mission_id' => $mission->id, 'user_id' => $request->user()->id],
            [
                'content' => 'Mission diambil oleh '.$request->user()->name.'.',
                'status' => 'submitted',
                'progress_percent' => 0,
                'submitted_at' => now(),
            ]
        );

        return view('missions.submit', [
            'title' => 'Submit Hasil Mission',
            'mission' => $mission->load('category'),
            'submission' => $submission,
        ]);
    }

    public function store(Request $request, Mission $mission, NotificationService $notifications): RedirectResponse
    {
        abort_unless($mission->status === 'published', 404);

        $existing = MissionSubmission::query()
            ->where('mission_id', $mission->id)
            ->first();
        abort_unless(! $existing || $existing->user_id === $request->user()->id, 422, 'Mission ini sudah diambil mahasiswa lain.');

        $attributes = $request->validate([
            'result_file' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg,zip', 'max:10240'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'result_file.mimes' => 'File harus berupa PDF, PNG, JPG, JPEG, atau ZIP.',
            'result_file.max' => 'Ukuran file maksimal 10MB.',
            'project_url.url' => 'Link project harus berupa URL yang valid.',
        ]);

        if (! $request->hasFile('result_file') && blank($attributes['project_url'] ?? null) && blank($attributes['notes'] ?? null)) {
            return back()
                ->withErrors(['notes' => 'Isi minimal satu: file, link project, atau catatan tambahan.'])
                ->withInput();
        }

        $submission = MissionSubmission::query()->firstOrCreate(
            ['mission_id' => $mission->id, 'user_id' => $request->user()->id],
            [
                'content' => 'Mission diambil oleh '.$request->user()->name.'.',
                'status' => 'submitted',
                'progress_percent' => 0,
                'submitted_at' => now(),
            ]
        );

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

        if ($mission->creator) {
            $notifications->send(
                $mission->creator,
                'submission',
                'Hasil mission masuk',
                $request->user()->name.' mengirim hasil untuk mission '.$mission->title.'.',
                ['mission_id' => $mission->id, 'submission_id' => $submission->id]
            );
        }

        return redirect()
            ->route('missions.show', $mission)
            ->with('status', 'Hasil mission berhasil dikirim. UMKM akan melakukan review.');
    }

    public function updateProgress(Request $request, Mission $mission): RedirectResponse
    {
        $attributes = $request->validate([
            'progress_percent' => ['required', 'integer', Rule::in([0, 25, 50, 75, 100])],
            'progress_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $submission = MissionSubmission::query()
            ->where('mission_id', $mission->id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        abort_if(in_array($submission->status, ['approved', 'reviewed'], true), 422, 'Progress tidak dapat diubah setelah hasil dikirim.');

        $submission->update([
            'progress_percent' => $attributes['progress_percent'],
            'progress_note' => $attributes['progress_note'],
            'progress_updated_at' => now(),
        ]);

        return back()->with('status', 'Progress mission berhasil diperbarui.');
    }

    public function download(MissionSubmission $submission)
    {
        abort_unless($submission->user_id === auth()->id() || $submission->mission?->creator_id === auth()->id() || auth()->user()?->role === 'admin', 403);
        abort_unless($submission->attachment_url && Storage::disk('public')->exists($submission->attachment_url), 404);

        return Storage::disk('public')->download($submission->attachment_url);
    }
}

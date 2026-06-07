<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Category;
use App\Models\Mission;
use App\Models\MissionSubmission;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminPanelController extends Controller
{
    public function dashboard(): View
    {
        $topBadge = Badge::query()
            ->selectRaw('name, count(*) as total')
            ->whereNotNull('user_id')
            ->groupBy('name')
            ->orderByDesc('total')
            ->first();

        return view('admin.dashboard', [
            'title' => 'Dashboard Admin',
            'stats' => [
                'total_mission' => Mission::query()->count(),
                'mission_selesai' => MissionSubmission::query()->where('status', 'approved')->count(),
                'mission_pending' => Mission::query()->where('status', 'draft')->count(),
                'mission_open' => Mission::query()->where('status', 'published')->count(),
                'mahasiswa_aktif' => User::query()->where('role', 'mahasiswa')->whereHas('missionSubmissions')->count(),
                'umkm_terbantu' => Mission::query()->whereNotNull('creator_id')->distinct('creator_id')->count('creator_id'),
                'total_kontribusi' => MissionSubmission::query()->count(),
                'badge_terbanyak' => $topBadge?->name ?? 'Belum ada',
            ],
        ]);
    }

    public function missions(): View
    {
        return view('admin.missions', [
            'title' => 'Validasi Mission',
            'missions' => Mission::query()->with(['category', 'creator'])->where('status', 'draft')->latest()->paginate(10),
            'rejectedMissions' => Mission::query()->with(['category', 'creator'])->where('status', 'archived')->latest()->limit(8)->get(),
        ]);
    }

    public function approveMission(Mission $mission, NotificationService $notifications): RedirectResponse
    {
        abort_unless($mission->status === 'draft', 404);

        $mission->update(['status' => 'published', 'rejection_reason' => null, 'approved_at' => now()]);

        if ($mission->creator) {
            $notifications->send($mission->creator, 'mission', 'Mission diterima', 'Mission '.$mission->title.' sudah disetujui admin.', ['mission_id' => $mission->id]);
        }

        return back()->with('status', 'Mission berhasil disetujui.');
    }

    public function rejectMission(Request $request, Mission $mission, NotificationService $notifications): RedirectResponse
    {
        abort_unless($mission->status === 'draft', 404);

        $attributes = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $mission->update(['status' => 'archived', 'rejection_reason' => $attributes['rejection_reason']]);

        if ($mission->creator) {
            $notifications->send($mission->creator, 'mission', 'Mission ditolak', $attributes['rejection_reason'], ['mission_id' => $mission->id]);
        }

        return back()->with('status', 'Mission berhasil ditolak.');
    }

    public function users(): View
    {
        return view('admin.users', [
            'title' => 'Kelola User',
            'users' => User::query()->withCount('missionSubmissions')->latest()->paginate(10),
        ]);
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', Rule::in(['mahasiswa', 'masyarakat', 'admin'])],
            'status_verification' => ['nullable', Rule::in(['pending', 'verified', 'rejected'])],
        ]);

        if ($attributes['role'] !== 'masyarakat') {
            unset($attributes['status_verification']);
        } else {
            $attributes['status_verification'] ??= 'pending';
        }

        $user->update($attributes);

        return back()->with('status', 'User berhasil diperbarui.');
    }

    public function categories(): View
    {
        return view('admin.categories', [
            'title' => 'Kelola Kategori',
            'categories' => Category::query()->withCount('missions')->orderBy('name')->paginate(10),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', 'max:12'],
            'badge_color' => ['nullable', 'string', 'max:32'],
            'text_color' => ['nullable', 'string', 'max:32'],
        ]);

        $attributes['slug'] = Str::slug($attributes['name']);
        $attributes = $this->normalizeCategoryVisuals($attributes);
        Category::query()->create($attributes);

        return back()->with('status', 'Kategori berhasil dibuat.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', 'max:12'],
            'badge_color' => ['nullable', 'string', 'max:32'],
            'text_color' => ['nullable', 'string', 'max:32'],
        ]);

        $attributes['slug'] = Str::slug($attributes['name']);
        $attributes = $this->normalizeCategoryVisuals($attributes);
        $category->update($attributes);

        return back()->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->missions()->exists()) {
            return back()->withErrors(['category' => 'Kategori masih dipakai mission, tidak bisa dihapus.']);
        }

        $category->delete();

        return back()->with('status', 'Kategori berhasil dihapus.');
    }

    public function badges(): View
    {
        return view('admin.badges', [
            'title' => 'Kelola Badge',
            'badges' => Badge::query()->latest()->paginate(12),
        ]);
    }

    public function storeBadge(Request $request): RedirectResponse
    {
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'required_points' => ['required', 'integer', 'min:0'],
        ]);

        Badge::query()->create($attributes + ['icon' => 'custom']);

        return back()->with('status', 'Badge berhasil dibuat.');
    }

    public function updateBadge(Request $request, Badge $badge): RedirectResponse
    {
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'required_points' => ['required', 'integer', 'min:0'],
        ]);

        $badge->update($attributes);

        return back()->with('status', 'Badge berhasil diperbarui.');
    }

    public function destroyBadge(Badge $badge): RedirectResponse
    {
        $badge->delete();

        return back()->with('status', 'Badge berhasil dihapus.');
    }

    public function monitoring(): View
    {
        return view('admin.monitoring', [
            'title' => 'Monitoring Mission',
            'submissions' => MissionSubmission::query()->with(['mission', 'user'])->latest()->paginate(12),
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function normalizeCategoryVisuals(array $attributes): array
    {
        $defaults = [
            'design' => ['DS', '#eef2ff', '#4338ca'],
            'social-media' => ['SM', '#ecfeff', '#0e7490'],
            'website-technology' => ['WT', '#eff6ff', '#1d4ed8'],
            'business-ideas' => ['BI', '#fefce8', '#a16207'],
            'data-administration' => ['DA', '#ecfdf5', '#047857'],
            'education-training' => ['ET', '#f5f3ff', '#6d28d9'],
        ];

        [$icon, $badgeColor, $textColor] = $defaults[$attributes['slug']] ?? [
            Str::upper(Str::substr($attributes['name'], 0, 2)),
            '#f1f5f9',
            '#334155',
        ];

        $attributes['icon'] = Str::upper($attributes['icon'] ?: $icon);
        $attributes['badge_color'] = $attributes['badge_color'] ?: $badgeColor;
        $attributes['text_color'] = $attributes['text_color'] ?: $textColor;

        return $attributes;
    }
}

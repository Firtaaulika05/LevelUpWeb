<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Services\BadgeService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        return match ($request->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'masyarakat' => redirect()->route('masyarakat.dashboard'),
            default => redirect()->route('mahasiswa.dashboard'),
        };
    }

    public function mahasiswa(Request $request, BadgeService $badgeService): View
    {
        $user = $request->user()->load([
            'missionSubmissions.mission.category',
            'missionSubmissions.reviews',
            'badges',
            'certificates.mission',
            'levelUpNotifications',
        ]);

        $completedSubmissions = $user->missionSubmissions
            ->where('status', 'approved')
            ->values();

        $inProgressSubmissions = $user->missionSubmissions
            ->whereIn('status', ['submitted', 'reviewed', 'rejected'])
            ->sortByDesc('updated_at')
            ->values();

        $completedMissionIds = $completedSubmissions
            ->pluck('mission_id')
            ->unique()
            ->values();

        $activeMissions = Mission::query()
            ->with('category')
            ->withCount('submissions')
            ->where('status', 'published')
            ->doesntHave('submissions')
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->whereNotIn('id', $completedMissionIds)
            ->latest('starts_at')
            ->limit(4)
            ->get();

        $totalPoints = $request->user()->syncXp();
        $level = max(1, intdiv($totalPoints, 250) + 1);
        $currentLevelPoints = $totalPoints % 250;
        $levelProgress = min(100, (int) round(($currentLevelPoints / 250) * 100));

        $recentActivities = collect()
            ->merge($user->missionSubmissions->map(fn ($submission) => [
                'title' => 'Submission misi',
                'description' => $submission->mission?->title ?? 'Misi LevelUp',
                'status' => ucfirst($submission->status),
                'date' => $submission->submitted_at ?? $submission->created_at,
            ]))
            ->merge($user->certificates->map(fn ($certificate) => [
                'title' => 'Sertifikat diterbitkan',
                'description' => $certificate->title,
                'status' => 'Selesai',
                'date' => $certificate->issued_at ?? $certificate->created_at,
            ]))
            ->merge($user->levelUpNotifications->map(fn ($notification) => [
                'title' => $notification->title,
                'description' => $notification->body ?? 'Notifikasi LevelUp',
                'status' => $notification->read_at ? 'Dibaca' : 'Baru',
                'date' => $notification->created_at,
            ]))
            ->sortByDesc('date')
            ->take(5)
            ->values();

        return view('dashboard-mahasiswa', [
            'title' => 'Dashboard Mahasiswa',
            'stats' => [
                'total_points' => $totalPoints,
                'completed_missions' => $completedMissionIds->count(),
                'active_missions' => $inProgressSubmissions->count(),
                'certificates' => $user->certificates->count(),
            ],
            'activeMissions' => $activeMissions,
            'inProgressSubmissions' => $inProgressSubmissions->take(4),
            'completedSubmissions' => $completedSubmissions->take(4),
            'badges' => $user->badges->sortByDesc('awarded_at')->values(),
            'latestBadges' => $user->badges->sortByDesc('awarded_at')->take(3)->values(),
            'badgeProgress' => $badgeService->progress($user),
            'level' => $level,
            'levelProgress' => $levelProgress,
            'currentLevelPoints' => $currentLevelPoints,
            'nextLevelPoints' => 250,
        ]);
    }

    public function masyarakat(Request $request): View
    {
        return app(UmkmDashboardController::class)->index($request);
    }

    public function achievements(Request $request, BadgeService $badgeService): View
    {
        $user = $request->user()->load(['badges', 'certificates.mission']);

        return view('achievements.index', [
            'title' => 'Badge & Sertifikat',
            'badges' => $user->badges->sortByDesc('awarded_at')->values(),
            'certificates' => $user->certificates->sortByDesc('issued_at')->values(),
            'badgeProgress' => $badgeService->progress($user),
            'xpSummary' => $badgeService->summary($user),
        ]);
    }

    public function admin(): View
    {
        return view('dashboard', [
            'title' => 'Dashboard Admin',
            'roleLabel' => 'Admin',
            'summary' => 'Pantau pengguna, validasi aktivitas, dan ringkasan operasional LevelUp.',
        ]);
    }

}

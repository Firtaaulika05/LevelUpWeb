<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\MissionSubmissionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\UmkmDashboardController;
use App\Services\YoutubeTutorialService;
use Illuminate\Support\Facades\Route;

Route::get('/', function (YoutubeTutorialService $youtube) {
    return view('landing', [
        'tutorialVideo' => $youtube->nibTutorial(),
    ]);
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('profile', fn () => view('profile.show', ['title' => 'Profil']))->name('profile.show');
    Route::get('dashboard/mahasiswa', [DashboardController::class, 'mahasiswa'])
        ->middleware('role:mahasiswa')
        ->name('mahasiswa.dashboard');
    Route::get('dashboard/masyarakat', [DashboardController::class, 'masyarakat'])
        ->middleware('role:masyarakat')
        ->name('masyarakat.dashboard');
    Route::get('dashboard/admin', [AdminPanelController::class, 'dashboard'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('missions', [MissionController::class, 'index'])->name('missions.index');
        Route::get('missions-saya', [MissionController::class, 'mine'])->name('missions.mine');
        Route::get('missions/{mission}/submit', [MissionSubmissionController::class, 'create'])->name('missions.submit');
        Route::post('missions/{mission}/submit', [MissionSubmissionController::class, 'store'])->name('missions.submit.store');
        Route::post('missions/{mission}/progress', [MissionSubmissionController::class, 'updateProgress'])->name('missions.progress.update');
        Route::get('missions/{mission}', [MissionController::class, 'show'])->name('missions.show');
        Route::post('missions/{mission}/take', [MissionController::class, 'take'])->name('missions.take');
        Route::get('portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
        Route::get('achievements', [DashboardController::class, 'achievements'])->name('achievements.index');
        Route::get('certificate/download', [CertificateController::class, 'download'])->name('certificate.download');
    });

    Route::get('submissions/{submission}/download', [MissionSubmissionController::class, 'download'])->name('submissions.download');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');

    Route::middleware('role:admin')->group(function () {
        Route::get('admin/missions/validation', [AdminPanelController::class, 'missions'])->name('admin.missions.validation');
        Route::post('admin/missions/{mission}/approve', [AdminPanelController::class, 'approveMission'])->name('admin.missions.approve');
        Route::post('admin/missions/{mission}/reject', [AdminPanelController::class, 'rejectMission'])->name('admin.missions.reject');
        Route::get('admin/missions/{mission}/edit', [MissionController::class, 'edit'])->name('missions.edit');
        Route::put('admin/missions/{mission}', [MissionController::class, 'update'])->name('missions.update');
        Route::get('admin/users', [AdminPanelController::class, 'users'])->name('admin.users');
        Route::put('admin/users/{user}', [AdminPanelController::class, 'updateUser'])->name('admin.users.update');
        Route::get('admin/categories', [AdminPanelController::class, 'categories'])->name('admin.categories');
        Route::post('admin/categories', [AdminPanelController::class, 'storeCategory'])->name('admin.categories.store');
        Route::put('admin/categories/{category}', [AdminPanelController::class, 'updateCategory'])->name('admin.categories.update');
        Route::delete('admin/categories/{category}', [AdminPanelController::class, 'destroyCategory'])->name('admin.categories.destroy');
        Route::get('admin/badges', [AdminPanelController::class, 'badges'])->name('admin.badges');
        Route::post('admin/badges', [AdminPanelController::class, 'storeBadge'])->name('admin.badges.store');
        Route::put('admin/badges/{badge}', [AdminPanelController::class, 'updateBadge'])->name('admin.badges.update');
        Route::delete('admin/badges/{badge}', [AdminPanelController::class, 'destroyBadge'])->name('admin.badges.destroy');
        Route::get('admin/monitoring', [AdminPanelController::class, 'monitoring'])->name('admin.monitoring');
    });

    Route::middleware('role:masyarakat')->group(function () {
        Route::get('umkm/missions/create', [UmkmDashboardController::class, 'create'])->name('umkm.missions.create');
        Route::post('umkm/missions', [UmkmDashboardController::class, 'store'])->name('umkm.missions.store');
        Route::get('umkm/missions/rejected', [UmkmDashboardController::class, 'rejected'])->name('umkm.missions.rejected');
        Route::get('umkm/missions/{mission}/edit', [UmkmDashboardController::class, 'edit'])->name('umkm.missions.edit');
        Route::put('umkm/missions/{mission}', [UmkmDashboardController::class, 'update'])->name('umkm.missions.update');
        Route::get('umkm/progress', [UmkmDashboardController::class, 'progress'])->name('umkm.progress');
        Route::get('umkm/history', [UmkmDashboardController::class, 'history'])->name('umkm.history');
        Route::get('umkm/reviews', [UmkmDashboardController::class, 'reviews'])->name('umkm.reviews');
        Route::post('umkm/reviews/{submission}', [UmkmDashboardController::class, 'reviewSubmission'])->name('umkm.reviews.update');
    });
});

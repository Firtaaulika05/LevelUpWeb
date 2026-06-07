<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BadgeController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DocumentationController;
use App\Http\Controllers\Api\MissionController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\YoutubeController;
use Illuminate\Support\Facades\Route;

Route::get('docs', [DocumentationController::class, 'index'])->name('api.docs');
Route::post('register', [AuthController::class, 'register'])->name('api.register');
Route::post('login', [AuthController::class, 'login'])->name('api.login');

Route::middleware('api.key')->get('secure-ping', fn () => response()->json([
    'success' => true,
    'message' => 'API key valid.',
    'data' => ['service' => 'LevelUp API'],
]));

Route::middleware(['auth.basic', 'role:admin'])->group(function () {
    Route::get('admin/stats/basic', [AdminController::class, 'stats'])->name('api.admin.stats.basic');
});

Route::get('youtube/search', [YoutubeController::class, 'search'])->name('api.youtube.search');
Route::get('youtube/video/{videoId}', [YoutubeController::class, 'show'])->name('api.youtube.show');
Route::get('youtube/recommendations', [YoutubeController::class, 'recommendations'])->name('api.youtube.recommendations');

use App\Http\Controllers\Api\RegionController;
Route::get('regions/provinces', [RegionController::class, 'provinces'])->name('api.regions.provinces');
Route::get('regions/cities/{provinceId}', [RegionController::class, 'cities'])->name('api.regions.cities');
Route::get('regions/districts/{cityId}', [RegionController::class, 'districts'])->name('api.regions.districts');

Route::middleware('auth:api')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::post('tokens/revoke', [AuthController::class, 'revoke'])->name('api.tokens.revoke');
    Route::get('me', [AuthController::class, 'me'])->name('api.me');

    Route::get('profile', [ProfileController::class, 'show'])->name('api.profile.show');
    Route::put('profile', [ProfileController::class, 'update'])->name('api.profile.update');

    Route::apiResource('missions', MissionController::class)->names('api.missions');
    Route::post('missions/{mission}/approve', [MissionController::class, 'approve'])->middleware('role:admin')->name('api.missions.approve');
    Route::post('missions/{mission}/reject', [MissionController::class, 'reject'])->middleware('role:admin')->name('api.missions.reject');
    Route::post('missions/{mission}/take', [MissionController::class, 'take'])->middleware('role:mahasiswa')->name('api.missions.take');
    Route::post('missions/{mission}/progress', [MissionController::class, 'progress'])->middleware('role:mahasiswa')->name('api.missions.progress');
    Route::post('missions/{mission}/submit', [MissionController::class, 'submit'])->middleware('role:mahasiswa')->name('api.missions.submit');
    Route::post('missions/{mission}/review', [ReviewController::class, 'reviewMission'])->middleware('role:masyarakat,admin')->name('api.missions.review');

    Route::get('categories', [CategoryController::class, 'index'])->name('api.categories.index');
    Route::post('categories', [CategoryController::class, 'store'])->middleware('role:admin')->name('api.categories.store');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->middleware('role:admin')->name('api.categories.update');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->middleware('role:admin')->name('api.categories.destroy');

    Route::get('reviews', [ReviewController::class, 'index'])->name('api.reviews.index');
    Route::post('reviews', [ReviewController::class, 'store'])->middleware('role:masyarakat,admin')->name('api.reviews.store');

    Route::get('badges', [BadgeController::class, 'index'])->name('api.badges.index');
    Route::get('my-badges', [BadgeController::class, 'mine'])->name('api.badges.mine');

    Route::get('admin/stats', [AdminController::class, 'stats'])->middleware('role:admin')->name('api.admin.stats');
    Route::get('admin/users', [AdminController::class, 'users'])->middleware('role:admin')->name('api.admin.users');
    Route::get('admin/users/{user}', [AdminController::class, 'showUser'])->middleware('role:admin')->name('api.admin.users.show');
    Route::put('admin/users/{user}', [AdminController::class, 'updateUser'])->middleware('role:admin')->name('api.admin.users.update');
    Route::delete('admin/users/{user}', [AdminController::class, 'destroyUser'])->middleware('role:admin')->name('api.admin.users.destroy');
});

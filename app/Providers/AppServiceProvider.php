<?php

namespace App\Providers;

use App\Repositories\Contracts\MissionRepositoryInterface;
use App\Repositories\Eloquent\MissionRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(MissionRepositoryInterface::class, MissionRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Mock external API dikelola langsung oleh EmsifaService dan YoutubeTutorialService.
        // Masing-masing service membaca env('DEMO_MOCK_EXTERNAL_API') dan mengembalikan
        // data fallback statis jika bernilai true, tanpa perlu koneksi internet.
    }
}


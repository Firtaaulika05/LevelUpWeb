<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Mission;
use App\Models\User;
use Illuminate\Database\Seeder;

class ApiTestingSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'api-admin@levelup.test'],
            ['name' => 'API Admin', 'role' => 'admin', 'password' => 'password']
        );

        $umkm = User::query()->updateOrCreate(
            ['email' => 'api-umkm@levelup.test'],
            ['name' => 'API UMKM', 'role' => 'masyarakat', 'password' => 'password']
        );

        User::query()->updateOrCreate(
            ['email' => 'api-mahasiswa@levelup.test'],
            ['name' => 'API Mahasiswa', 'role' => 'mahasiswa', 'password' => 'password']
        );

        $category = Category::query()->updateOrCreate(
            ['slug' => 'api-design'],
            [
                'name' => 'API Design',
                'description' => 'Kategori contoh untuk testing API.',
                'icon' => 'AD',
                'badge_color' => '#eef2ff',
                'text_color' => '#4338ca',
            ]
        );

        Mission::query()->updateOrCreate(
            ['slug' => 'api-sample-mission'],
            [
                'category_id' => $category->id,
                'creator_id' => $umkm->id,
                'title' => 'API Sample Mission',
                'description' => 'Mission contoh untuk dites di Postman.',
                'umkm_name' => 'UMKM API Sample',
                'points' => Mission::pointsForDifficulty('mudah'),
                'difficulty' => 'mudah',
                'complexity_level' => 'basic',
                'status' => 'published',
                'approved_at' => now(),
                'starts_at' => now(),
                'ends_at' => now()->addWeeks(2),
            ]
        );

        $admin->syncXp();
    }
}

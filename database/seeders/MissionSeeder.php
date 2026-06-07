<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\Mission;
use App\Models\MissionSubmission;
use App\Models\Notification;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MissionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@levelup.test'],
            ['name' => 'Admin LevelUp', 'role' => 'admin', 'password' => 'password']
        );

        $participants = collect([
            ['name' => 'Mahasiswa LevelUp', 'email' => 'mahasiswa@levelup.test', 'role' => 'mahasiswa'],
            ['name' => 'Masyarakat LevelUp', 'email' => 'masyarakat@levelup.test', 'role' => 'masyarakat'],
        ])->map(fn (array $user) => User::query()->firstOrCreate(
            ['email' => $user['email']],
            $user + ['password' => 'password']
        ));

        $categories = collect([
            ['name' => 'Design', 'slug' => 'design', 'description' => 'Logo, poster, banner, kemasan, dan feed Instagram.', 'icon' => 'DS', 'badge_color' => '#eef2ff', 'text_color' => '#4338ca'],
            ['name' => 'Social Media', 'slug' => 'social-media', 'description' => 'Konten Instagram, caption, dan branding sosial media.', 'icon' => 'SM', 'badge_color' => '#ecfeff', 'text_color' => '#0e7490'],
            ['name' => 'Website & Technology', 'slug' => 'website-technology', 'description' => 'Landing page, website sederhana, dan setup digital.', 'icon' => 'WT', 'badge_color' => '#eff6ff', 'text_color' => '#1d4ed8'],
            ['name' => 'Business & Ideas', 'slug' => 'business-ideas', 'description' => 'Ide produk, strategi usaha, branding usaha, dan inovasi bisnis.', 'icon' => 'BI', 'badge_color' => '#fefce8', 'text_color' => '#a16207'],
            ['name' => 'Data & Administration', 'slug' => 'data-administration', 'description' => 'Excel, input data, dan laporan sederhana.', 'icon' => 'DA', 'badge_color' => '#ecfdf5', 'text_color' => '#047857'],
            ['name' => 'Education & Training', 'slug' => 'education-training', 'description' => 'Mentoring digital, pelatihan teknologi, dan edukasi penggunaan aplikasi.', 'icon' => 'ET', 'badge_color' => '#f5f3ff', 'text_color' => '#6d28d9'],
        ])->map(fn (array $category) => Category::query()->updateOrCreate(
            ['slug' => $category['slug']],
            $category
        ));

        $missions = collect([
            [
                'category' => 'design',
                'title' => 'Buat Logo Usaha Minuman',
                'slug' => 'buat-logo-usaha-minuman',
                'description' => 'Bantu UMKM membuat logo sederhana untuk kemasan cup dan feed Instagram.',
                'umkm_name' => 'Kopi Rintis Nusantara',
                'points' => Mission::pointsForDifficulty('mudah'),
                'difficulty' => 'mudah',
            ],
            [
                'category' => 'social-media',
                'title' => 'Susun Caption Instagram Produk Baru',
                'slug' => 'susun-caption-instagram-produk-baru',
                'description' => 'Buat caption singkat untuk lima produk agar posting Instagram lebih rapi dan mudah dipahami.',
                'umkm_name' => 'Warung Lestari Mandiri',
                'points' => Mission::pointsForDifficulty('sedang'),
                'difficulty' => 'sedang',
            ],
            [
                'category' => 'website-technology',
                'title' => 'Buat Landing Page Sederhana',
                'slug' => 'buat-landing-page-sederhana',
                'description' => 'Bantu UMKM membuat landing page sederhana berisi profil usaha, produk, dan kontak.',
                'umkm_name' => 'Batik Cipta Lokal',
                'points' => Mission::pointsForDifficulty('sulit'),
                'difficulty' => 'sulit',
            ],
            [
                'category' => 'business-ideas',
                'title' => 'Optimasi Etalase Produk UMKM',
                'slug' => 'optimasi-etalase-produk-umkm',
                'description' => 'Bantu UMKM menyusun ulang etalase produk agar lebih mudah dipahami pelanggan.',
                'umkm_name' => 'Dapur Rasa Kencana',
                'points' => Mission::pointsForDifficulty('sedang'),
                'difficulty' => 'sedang',
                'seed_submissions' => false,
            ],
        ])->map(function (array $mission) use ($admin, $categories) {
            $category = $categories->firstWhere('slug', $mission['category']);

            $missionModel = Mission::query()->updateOrCreate(
                ['slug' => $mission['slug']],
                [
                    'category_id' => $category->id,
                    'creator_id' => $participants->firstWhere('role', 'masyarakat')?->id,
                    'title' => $mission['title'],
                    'description' => $mission['description'],
                    'umkm_name' => $mission['umkm_name'],
                    'points' => $mission['points'],
                    'difficulty' => $mission['difficulty'],
                    'status' => 'published',
                    'starts_at' => now()->subWeek(),
                    'ends_at' => now()->addMonth(),
                ]
            );

            return [
                'model' => $missionModel,
                'seed_submissions' => $mission['seed_submissions'] ?? true,
            ];
        });

        foreach ($missions as $missionSeed) {
            if (! $missionSeed['seed_submissions']) {
                continue;
            }

            $mission = $missionSeed['model'];

            foreach ($participants as $participant) {
                $submission = MissionSubmission::query()->updateOrCreate(
                    [
                        'mission_id' => $mission->id,
                        'user_id' => $participant->id,
                    ],
                    [
                        'content' => 'Hasil mission untuk '.$mission->title.' oleh '.$participant->name.'.',
                        'attachment_url' => null,
                        'status' => 'approved',
                        'submitted_at' => now()->subDays(2),
                    ]
                );

                Review::query()->updateOrCreate(
                    ['mission_submission_id' => $submission->id],
                    [
                        'reviewer_id' => $admin->id,
                        'score' => 90,
                        'feedback' => 'Submission sudah memenuhi kriteria misi.',
                        'status' => 'approved',
                        'reviewed_at' => now()->subDay(),
                    ]
                );

                Certificate::query()->updateOrCreate(
                    ['certificate_code' => 'LVL-'.$submission->id.'-'.Str::upper(Str::slug($mission->slug, ''))],
                    [
                        'user_id' => $participant->id,
                        'mission_id' => $mission->id,
                        'mission_submission_id' => $submission->id,
                        'title' => 'Sertifikat '.$mission->title,
                        'issued_at' => now(),
                    ]
                );

                Notification::query()->updateOrCreate(
                    [
                        'user_id' => $participant->id,
                        'type' => 'mission',
                        'title' => 'Misi disetujui',
                        'body' => 'Submission untuk '.$mission->title.' sudah disetujui.',
                    ],
                    [
                        'data' => ['mission_id' => $mission->id],
                        'read_at' => null,
                    ]
                );
            }
        }
    }
}

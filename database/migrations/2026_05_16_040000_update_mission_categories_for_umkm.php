<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $renames = [
            'pengembangan-diri' => ['Design', 'design', 'Logo, poster, banner, kemasan, dan feed Instagram.'],
            'dampak-sosial' => ['Social Media', 'social-media', 'Konten Instagram, caption, dan branding sosial media.'],
            'literasi-digital' => ['Website & Technology', 'website-technology', 'Landing page, website sederhana, dan setup digital.'],
        ];

        foreach ($renames as $oldSlug => [$name, $slug, $description]) {
            DB::table('categories')
                ->where('slug', $oldSlug)
                ->update([
                    'name' => $name,
                    'slug' => $slug,
                    'description' => $description,
                    'updated_at' => now(),
                ]);
        }

        foreach ($this->categories() as $category) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $category['slug']],
                $category + ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        foreach (['business-ideas', 'data-administration', 'education-training'] as $slug) {
            DB::table('categories')
                ->where('slug', $slug)
                ->whereNotExists(function ($query) {
                    $query->selectRaw('1')
                        ->from('missions')
                        ->whereColumn('missions.category_id', 'categories.id');
                })
                ->delete();
        }
    }

    private function categories(): array
    {
        return [
            ['name' => 'Design', 'slug' => 'design', 'description' => 'Logo, poster, banner, kemasan, dan feed Instagram.'],
            ['name' => 'Social Media', 'slug' => 'social-media', 'description' => 'Konten Instagram, caption, dan branding sosial media.'],
            ['name' => 'Website & Technology', 'slug' => 'website-technology', 'description' => 'Landing page, website sederhana, dan setup digital.'],
            ['name' => 'Business & Ideas', 'slug' => 'business-ideas', 'description' => 'Ide produk, strategi usaha, branding usaha, dan inovasi bisnis.'],
            ['name' => 'Data & Administration', 'slug' => 'data-administration', 'description' => 'Excel, input data, dan laporan sederhana.'],
            ['name' => 'Education & Training', 'slug' => 'education-training', 'description' => 'Mentoring digital, pelatihan teknologi, dan edukasi penggunaan aplikasi.'],
        ];
    }
};

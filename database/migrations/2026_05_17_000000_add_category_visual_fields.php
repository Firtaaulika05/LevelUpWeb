<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (! Schema::hasColumn('categories', 'icon')) {
                $table->string('icon', 12)->nullable()->after('description');
            }
            if (! Schema::hasColumn('categories', 'badge_color')) {
                $table->string('badge_color', 32)->nullable()->after('icon');
            }
            if (! Schema::hasColumn('categories', 'text_color')) {
                $table->string('text_color', 32)->nullable()->after('badge_color');
            }
        });

        foreach ($this->categories() as $category) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $category['slug']],
                $category + ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            foreach (['text_color', 'badge_color', 'icon'] as $column) {
                if (Schema::hasColumn('categories', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    private function categories(): array
    {
        return [
            ['name' => 'Design', 'slug' => 'design', 'description' => 'Logo, poster, banner, kemasan, dan feed Instagram.', 'icon' => 'DS', 'badge_color' => '#eef2ff', 'text_color' => '#4338ca'],
            ['name' => 'Social Media', 'slug' => 'social-media', 'description' => 'Konten Instagram, caption, dan branding sosial media.', 'icon' => 'SM', 'badge_color' => '#ecfeff', 'text_color' => '#0e7490'],
            ['name' => 'Website & Technology', 'slug' => 'website-technology', 'description' => 'Landing page, website sederhana, dan setup digital.', 'icon' => 'WT', 'badge_color' => '#eff6ff', 'text_color' => '#1d4ed8'],
            ['name' => 'Business & Ideas', 'slug' => 'business-ideas', 'description' => 'Ide produk, strategi usaha, branding usaha, dan inovasi bisnis.', 'icon' => 'BI', 'badge_color' => '#fefce8', 'text_color' => '#a16207'],
            ['name' => 'Data & Administration', 'slug' => 'data-administration', 'description' => 'Excel, input data, dan laporan sederhana.', 'icon' => 'DA', 'badge_color' => '#ecfdf5', 'text_color' => '#047857'],
            ['name' => 'Education & Training', 'slug' => 'education-training', 'description' => 'Mentoring digital, pelatihan teknologi, dan edukasi penggunaan aplikasi.', 'icon' => 'ET', 'badge_color' => '#f5f3ff', 'text_color' => '#6d28d9'],
        ];
    }
};

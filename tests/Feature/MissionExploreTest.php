<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Mission;
use App\Models\MissionSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MissionExploreTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_can_explore_filter_view_and_take_mission(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $category = Category::factory()->create(['name' => 'Literasi Digital']);
        $mission = Mission::factory()->create([
            'category_id' => $category->id,
            'title' => 'Optimasi Toko Online',
            'description' => 'Bantu UMKM mengatur katalog produk digital.',
            'umkm_name' => 'Toko Sinar Lokal',
            'difficulty' => 'sedang',
            'status' => 'published',
            'ends_at' => now()->addWeek(),
        ]);

        $this->actingAs($student)
            ->get(route('missions.index', [
                'search' => 'Toko Sinar',
                'category' => $category->id,
                'difficulty' => 'sedang',
            ]))
            ->assertOk()
            ->assertSee('Optimasi Toko Online')
            ->assertSee('Literasi Digital')
            ->assertSee('Toko Sinar Lokal')
            ->assertSee('Sedang');

        $this->actingAs($student)
            ->get(route('missions.show', $mission))
            ->assertOk()
            ->assertSee('Ambil Mission');

        $this->actingAs($student)
            ->post(route('missions.take', $mission))
            ->assertRedirect(route('missions.show', $mission));

        $this->assertDatabaseHas('mission_submissions', [
            'mission_id' => $mission->id,
            'user_id' => $student->id,
            'status' => 'submitted',
        ]);
    }

    public function test_admin_can_validate_and_edit_mission_without_creating_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $umkm = User::factory()->create(['role' => 'masyarakat']);
        $category = Category::factory()->create();
        $mission = Mission::factory()->create([
            'category_id' => $category->id,
            'creator_id' => $umkm->id,
            'title' => 'Audit Brand UMKM',
            'description' => 'Analisis identitas brand dan rekomendasi perbaikan.',
            'umkm_name' => 'Studio Karya Lokal',
            'points' => 140,
            'difficulty' => 'mudah',
            'status' => 'draft',
            'starts_at' => now(),
            'ends_at' => now()->addWeek(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.missions.validation'))
            ->assertOk()
            ->assertSee('Audit Brand UMKM')
            ->assertSee('Edit Mission');

        $this->actingAs($admin)
            ->get(route('missions.edit', $mission))
            ->assertOk()
            ->assertSee(route('admin.missions.validation'), false);

        $this->actingAs($admin)->put(route('missions.update', $mission), [
            'category_id' => $category->id,
            'title' => 'Audit Brand UMKM Baru',
            'description' => 'Analisis identitas brand dan rekomendasi perbaikan.',
            'umkm_name' => 'Studio Karya Lokal',
            'points' => 160,
            'difficulty' => 'sedang',
            'status' => 'published',
            'starts_at' => now()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addWeeks(2)->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('admin.missions.validation'));

        $this->assertDatabaseHas('missions', [
            'id' => $mission->id,
            'title' => 'Audit Brand UMKM Baru',
            'points' => 75,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.missions.approve', $mission))
            ->assertNotFound();
    }

    public function test_taking_same_mission_twice_does_not_duplicate_submission(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $mission = Mission::factory()->create(['status' => 'published']);

        $this->actingAs($student)->post(route('missions.take', $mission));
        $this->actingAs($student)->post(route('missions.take', $mission));

        $this->assertSame(1, MissionSubmission::query()
            ->where('mission_id', $mission->id)
            ->where('user_id', $student->id)
            ->count());
    }
}

<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Mission;
use App\Models\MissionSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UmkmDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_umkm_dashboard_pages_render_with_clear_data(): void
    {
        $umkm = User::factory()->create(['role' => 'masyarakat']);
        $category = Category::factory()->create(['name' => 'Dampak Sosial']);
        $mission = Mission::factory()->create([
            'creator_id' => $umkm->id,
            'category_id' => $category->id,
            'title' => 'Bantu Foto Produk',
            'umkm_name' => 'Dapur Rasa Test',
            'status' => 'published',
        ]);
        MissionSubmission::factory()->create([
            'mission_id' => $mission->id,
            'status' => 'submitted',
        ]);

        $this->actingAs($umkm)->get(route('masyarakat.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard UMKM')
            ->assertSee('Buat Bantuan');

        $this->actingAs($umkm)->get(route('umkm.progress'))
            ->assertOk()
            ->assertSee('Bantu Foto Produk')
            ->assertSee('Perlu dicek');

        $this->actingAs($umkm)->get(route('umkm.history'))
            ->assertOk()
            ->assertSee('Dampak Sosial');

        $this->actingAs($umkm)->get(route('umkm.reviews'))
            ->assertOk()
            ->assertSee('Review Mahasiswa');
    }

    public function test_umkm_can_create_mission_and_review_student_submission(): void
    {
        $umkm = User::factory()->create(['role' => 'masyarakat']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $category = Category::factory()->create();

        $this->actingAs($umkm)->post(route('umkm.missions.store'), [
            'category_id' => $category->id,
            'title' => 'Rapikan Deskripsi Produk',
            'description' => 'Tolong bantu buat deskripsi produk agar mudah dipahami pembeli.',
            'umkm_name' => 'Toko Rapi Test',
            'points' => 100,
            'difficulty' => 'mudah',
            'ends_at' => now()->addWeek()->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('umkm.history'));

        $mission = Mission::query()->where('title', 'Rapikan Deskripsi Produk')->firstOrFail();

        $submission = MissionSubmission::factory()->create([
            'mission_id' => $mission->id,
            'user_id' => $student->id,
            'status' => 'submitted',
        ]);

        $this->actingAs($umkm)->post(route('umkm.reviews.update', $submission), [
            'status' => 'approved',
            'feedback' => 'Hasil sudah jelas dan mudah dipakai.',
        ])->assertRedirect();

        $this->assertDatabaseHas('mission_submissions', [
            'id' => $submission->id,
            'status' => 'approved',
        ]);

        $this->assertDatabaseHas('reviews', [
            'mission_submission_id' => $submission->id,
            'reviewer_id' => $umkm->id,
            'status' => 'approved',
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Badge;
use App\Models\Category;
use App\Models\Mission;
use App\Models\MissionSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdvancedLevelUpFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_submit_result_and_get_portfolio_badge_certificate_after_review(): void
    {
        Storage::fake('public');

        $student = User::factory()->create(['role' => 'mahasiswa']);
        $umkm = User::factory()->create(['role' => 'masyarakat']);
        $category = Category::factory()->create(['name' => 'Digital']);
        $mission = Mission::factory()->create([
            'creator_id' => $umkm->id,
            'category_id' => $category->id,
            'status' => 'published',
            'title' => 'Landing Page UMKM',
            'points' => 250,
        ]);

        $this->actingAs($student)->post(route('missions.take', $mission));

        $this->actingAs($student)->post(route('missions.submit.store', $mission), [
            'result_file' => UploadedFile::fake()->create('hasil.pdf', 100, 'application/pdf'),
            'project_url' => 'https://example.com/project',
            'notes' => 'Hasil sudah siap direview.',
        ])->assertRedirect(route('missions.show', $mission));

        $submission = MissionSubmission::query()->where('mission_id', $mission->id)->where('user_id', $student->id)->firstOrFail();

        $this->assertSame('reviewed', $submission->status);
        $this->assertNotNull($submission->attachment_url);

        $this->actingAs($umkm)->post(route('umkm.reviews.update', $submission), [
            'status' => 'approved',
            'rating' => 5,
            'feedback' => 'Hasil rapi dan mudah dipakai.',
        ])->assertRedirect();

        $this->assertDatabaseHas('badges', [
            'user_id' => $student->id,
            'slug' => 'bronze-contributor',
        ]);

        $this->actingAs($student)->get(route('portfolio.index'))
            ->assertOk()
            ->assertSee('Landing Page UMKM')
            ->assertSee('Hasil rapi dan mudah dipakai.');

        $this->actingAs($student)->get(route('certificate.download'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_admin_panel_routes_and_badge_crud_work(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();
        $mission = Mission::factory()->create([
            'category_id' => $category->id,
            'status' => 'draft',
            'complexity_level' => 'advanced',
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Analytics Dashboard');
        $this->actingAs($admin)->get(route('admin.missions.validation'))->assertOk()->assertSee('Warning');
        $this->actingAs($admin)->post(route('admin.missions.approve', $mission))->assertRedirect();

        $this->assertDatabaseHas('missions', [
            'id' => $mission->id,
            'status' => 'published',
        ]);

        $this->actingAs($admin)->post(route('admin.badges.store'), [
            'name' => 'Demo Badge',
            'slug' => 'demo-badge',
            'description' => 'Badge demo',
            'required_points' => 2,
        ])->assertRedirect();

        $badge = Badge::query()->where('slug', 'demo-badge')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.badges.update', $badge), [
            'name' => 'Demo Badge Updated',
            'description' => 'Badge demo update',
            'required_points' => 3,
        ])->assertRedirect();

        $this->assertDatabaseHas('badges', [
            'id' => $badge->id,
            'name' => 'Demo Badge Updated',
        ]);
    }
}

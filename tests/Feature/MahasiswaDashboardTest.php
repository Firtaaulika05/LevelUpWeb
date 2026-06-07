<?php

namespace Tests\Feature;

use App\Models\Badge;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Mission;
use App\Models\MissionSubmission;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_dashboard_displays_levelup_data(): void
    {
        $student = User::factory()->create([
            'role' => 'mahasiswa',
            'name' => 'Mahasiswa Test',
        ]);

        $category = Category::factory()->create(['name' => 'Dampak Sosial']);
        $completedMission = Mission::factory()->create([
            'category_id' => $category->id,
            'points' => 150,
            'status' => 'published',
        ]);
        Mission::factory()->create([
            'category_id' => $category->id,
            'title' => 'Mission Aktif Test',
            'status' => 'published',
            'ends_at' => now()->addWeek(),
        ]);

        $submission = MissionSubmission::factory()->create([
            'mission_id' => $completedMission->id,
            'user_id' => $student->id,
            'status' => 'approved',
            'submitted_at' => now(),
        ]);

        Badge::factory()->create([
            'user_id' => $student->id,
            'name' => 'Starter Impact',
            'slug' => 'starter-impact',
            'awarded_at' => now(),
        ]);

        Certificate::factory()->create([
            'user_id' => $student->id,
            'mission_id' => $completedMission->id,
            'mission_submission_id' => $submission->id,
            'title' => 'Sertifikat Mission Test',
        ]);

        Notification::factory()->create([
            'user_id' => $student->id,
            'title' => 'Misi disetujui',
        ]);

        $response = $this->actingAs($student)->get(route('mahasiswa.dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Mahasiswa');
        $response->assertSee('Mission Aktif Test');
        $response->assertSee('Starter Impact');
        $response->assertSee('150');
    }
}

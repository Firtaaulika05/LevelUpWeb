<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Mission;
use App\Models\MissionSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
// use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LevelUpApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_api_issues_bearer_token_and_returns_current_user(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'API Student',
            'email' => 'api-student@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'mahasiswa',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['token', 'role', 'user' => ['id', 'name', 'email', 'role']]]);

        $token = $response->json('data.token');

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'api-student@example.test');

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk();
    }

    public function test_api_key_and_basic_auth_endpoints_work(): void
    {
        config(['services.levelup.api_key' => 'levelup-secret-key']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->getJson('/api/secure-ping')->assertUnauthorized();
        $this->withHeader('X-API-KEY', 'levelup-secret-key')
            ->getJson('/api/secure-ping')
            ->assertOk()
            ->assertJsonPath('success', true);

        $basic = base64_encode($admin->email.':password');
        $this->withHeader('Authorization', 'Basic '.$basic)
            ->getJson('/api/admin/stats/basic')
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_mission_api_crud_and_flow(): void
    {
        $category = Category::factory()->create();
        $umkm = User::factory()->create(['role' => 'masyarakat']);
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'mahasiswa']);

        $adminToken = auth('api')->login($admin);

        $this->withToken($adminToken)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.role', 'admin');

        $this->actingAs($umkm, 'api');
        $create = $this->postJson('/api/missions', [
            'category_id' => $category->id,
            'title' => 'API Mission Design',
            'description' => 'Buat desain feed sederhana untuk UMKM.',
            'umkm_name' => 'UMKM API',
            'difficulty' => 'sedang',
            'ends_at' => now()->addWeek()->toDateTimeString(),
        ]);

        $create->assertCreated()
            ->assertJsonPath('data.status', 'draft')
            ->assertJsonPath('data.points', 75);

        $missionId = $create->json('data.id');

        $this->actingAs($admin, 'api');
        $this->postJson("/api/missions/{$missionId}/approve")
            ->assertOk()
            ->assertJsonPath('data.status', 'published');

        $this->actingAs($student, 'api');
        $this->postJson("/api/missions/{$missionId}/take")
            ->assertOk();

        $this->postJson("/api/missions/{$missionId}/progress", [
                'progress_percent' => 50,
                'progress_note' => 'Draft awal selesai.',
            ])
            ->assertOk()
            ->assertJsonPath('data.progress_percent', 50);

        $this->postJson("/api/missions/{$missionId}/submit", [
                'project_url' => 'https://example.com/result',
                'notes' => 'Hasil siap direview.',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'reviewed');

        $submission = MissionSubmission::query()->where('mission_id', $missionId)->firstOrFail();

        $this->actingAs($umkm, 'api');
        $this->postJson("/api/missions/{$missionId}/review", [
                'mission_submission_id' => $submission->id,
                'status' => 'approved',
                'rating' => 5,
                'feedback' => 'Hasil API bagus.',
            ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'approved');
    }
}

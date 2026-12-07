<?php

namespace Tests\Feature\Api\Admin;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_routes_return_401_without_a_token(): void
    {
        $this->getJson('/api/admin/projects')->assertUnauthorized();
    }

    public function test_project_routes_return_403_for_non_admin_users(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->getJson('/api/admin/projects')->assertForbidden();
    }

    public function test_admin_token_without_management_ability_returns_403(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $token = $admin->createToken('read-only', ['read'])->plainTextToken;

        $this->withToken($token)->getJson('/api/admin/projects')->assertForbidden();
    }

    public function test_admin_can_create_update_and_delete_a_project_with_skills(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $token = $admin->createToken('test-admin', ['admin:manage'])->plainTextToken;
        $skill = Skill::create([
            'name' => 'Laravel',
            'category' => 'Backend',
            'level' => 'Intermediate',
        ]);

        $created = $this->withToken($token)->postJson('/api/admin/projects', [
            'title' => 'Portfolio API',
            'slug' => 'portfolio-api',
            'summary' => 'API project summary',
            'description' => 'A detailed project description.',
            'skill_ids' => [$skill->id],
        ]);

        $created->assertCreated()
            ->assertJsonPath('data.slug', 'portfolio-api')
            ->assertJsonPath('data.skills.0.id', $skill->id);

        $projectId = $created->json('data.id');

        $this->assertDatabaseHas('projects', [
            'id' => $projectId,
            'is_featured' => false,
        ]);
        $this->assertDatabaseHas('project_skill', [
            'project_id' => $projectId,
            'skill_id' => $skill->id,
        ]);

        $this->withToken($token)->patchJson("/api/admin/projects/{$projectId}", [
            'title' => 'Updated Portfolio API',
        ])->assertOk()
            ->assertJsonPath('data.title', 'Updated Portfolio API')
            ->assertJsonPath('data.skills.0.id', $skill->id);

        $this->withToken($token)->deleteJson("/api/admin/projects/{$projectId}")->assertNoContent();

        $this->assertDatabaseMissing('projects', ['id' => $projectId]);
        $this->assertDatabaseMissing('project_skill', ['project_id' => $projectId]);
    }

    public function test_invalid_project_payload_returns_422_without_creating_a_record(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $token = $admin->createToken('test-admin', ['admin:manage'])->plainTextToken;

        $this->withToken($token)->postJson('/api/admin/projects', [
            'skill_ids' => [999],
        ])->assertUnprocessable()
            ->assertInvalid([
                'title' => 'Judul proyek wajib diisi.',
                'slug' => 'Slug proyek wajib diisi.',
                'summary' => 'Ringkasan proyek wajib diisi.',
                'description' => 'Deskripsi proyek wajib diisi.',
                'skill_ids.0' => 'Keahlian yang dipilih tidak tersedia.',
            ]);

        $this->assertDatabaseCount('projects', 0);
    }
}

<?php

namespace Tests\Feature\Api\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkillControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_skill(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $token = $admin->createToken('test-admin', ['admin:manage'])->plainTextToken;

        $created = $this->withToken($token)->postJson('/api/admin/skills', [
            'name' => 'PHP',
            'category' => 'Backend',
            'level' => 'Intermediate',
            'icon' => 'php',
        ]);

        $created->assertCreated()
            ->assertJsonPath('data.name', 'PHP');

        $skillId = $created->json('data.id');

        $this->assertDatabaseHas('skills', [
            'id' => $skillId,
            'name' => 'PHP',
        ]);

        $this->withToken($token)->patchJson("/api/admin/skills/{$skillId}", [
            'name' => 'PHP 8',
        ])->assertOk()
            ->assertJsonPath('data.name', 'PHP 8');

        $this->withToken($token)->deleteJson("/api/admin/skills/{$skillId}")->assertNoContent();

        $this->assertDatabaseMissing('skills', ['id' => $skillId]);
    }

    public function test_invalid_skill_category_returns_422_and_public_skill_api_stays_available(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $token = $admin->createToken('test-admin', ['admin:manage'])->plainTextToken;

        $this->withToken($token)->postJson('/api/admin/skills', [
            'name' => 'Unknown',
            'category' => 'Operating System',
            'level' => 'Intermediate',
        ])->assertUnprocessable()
            ->assertInvalid([
                'category' => 'Kategori keahlian tidak valid.',
            ]);

        $this->assertDatabaseCount('skills', 0);

        $this->getJson('/api/portfolio/skills')->assertOk()
            ->assertJsonPath('data', []);
    }
}

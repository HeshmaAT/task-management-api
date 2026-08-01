<?php

namespace Tests\Feature\Project;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TestCase;

class ProjectApiTest extends TestCase
{
    use AuthenticatesApiUsers, RefreshDatabase;

    public function test_user_can_create_project(): void
    {
        $user = $this->authenticate();

        $response = $this->postJson('/api/v1/projects', [
            'name' => 'Task Management API',
            'description' => 'Laravel technical assessment.',
            'status' => 'active',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Project created successfully.')
            ->assertJsonPath('data.name', 'Task Management API')
            ->assertJsonPath('data.status', 'active')
            ->assertJsonPath('data.tasks_count', 0);

        $this->assertDatabaseHas('projects', [
            'user_id' => $user->id,
            'name' => 'Task Management API',
            'status' => 'active',
        ]);
    }

    public function test_project_creation_requires_valid_data(): void
    {
        $this->authenticate();

        $response = $this->postJson('/api/v1/projects', [
            'name' => '',
            'status' => 'invalid-status',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors([
                'name',
                'status',
            ]);
    }

    public function test_user_only_sees_his_own_projects(): void
    {
        $user = $this->authenticate();
        $otherUser = User::factory()->create();

        Project::factory()->count(2)->for($user)->create();
        Project::factory()->for($otherUser)->create([
            'name' => 'Another User Project',
        ]);

        $response = $this->getJson('/api/v1/projects');

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.total', 2)
            ->assertJsonCount(2, 'data')
            ->assertJsonMissing([
                'name' => 'Another User Project',
            ]);
    }

    public function test_user_can_view_his_project(): void
    {
        $user = $this->authenticate();

        $project = Project::factory()
            ->for($user)
            ->create([
                'name' => 'My Project',
            ]);

        Task::factory()->count(3)->for($project)->create();

        $response = $this->getJson("/api/v1/projects/{$project->id}");

        $response
            ->assertOk()
            ->assertJsonPath('data.id', $project->id)
            ->assertJsonPath('data.name', 'My Project')
            ->assertJsonPath('data.tasks_count', 3);
    }

    public function test_user_cannot_view_another_users_project(): void
    {
        $this->authenticate();

        $project = Project::factory()->create();

        $response = $this->getJson("/api/v1/projects/{$project->id}");

        $response
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }

    public function test_user_can_update_his_project(): void
    {
        $user = $this->authenticate();

        $project = Project::factory()
            ->for($user)
            ->active()
            ->create();

        $response = $this->patchJson("/api/v1/projects/{$project->id}", [
            'name' => 'Updated Project',
            'status' => 'completed',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.name', 'Updated Project')
            ->assertJsonPath('data.status', 'completed');

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'name' => 'Updated Project',
            'status' => 'completed',
        ]);
    }

    public function test_user_cannot_update_another_users_project(): void
    {
        $this->authenticate();

        $project = Project::factory()->create();

        $response = $this->patchJson("/api/v1/projects/{$project->id}", [
            'name' => 'Unauthorized Update',
        ]);

        $response->assertForbidden();

        $this->assertDatabaseMissing('projects', [
            'id' => $project->id,
            'name' => 'Unauthorized Update',
        ]);
    }

    public function test_deleting_project_soft_deletes_project_and_tasks(): void
    {
        $user = $this->authenticate();

        $project = Project::factory()->for($user)->create();

        $tasks = Task::factory()
            ->count(3)
            ->for($project)
            ->create();

        $response = $this->deleteJson("/api/v1/projects/{$project->id}");

        $response->assertNoContent();

        $this->assertSoftDeleted('projects', [
            'id' => $project->id,
        ]);

        foreach ($tasks as $task) {
            $this->assertSoftDeleted('tasks', [
                'id' => $task->id,
            ]);
        }
    }
}

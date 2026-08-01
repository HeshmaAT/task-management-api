<?php

namespace Tests\Feature\Task;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use AuthenticatesApiUsers, RefreshDatabase;

    public function test_user_can_create_task_inside_his_project(): void
    {
        $user = $this->authenticate();

        $project = Project::factory()->for($user)->create();

        $response = $this->postJson("/api/v1/projects/{$project->id}/tasks", [
            'title' => 'Implement Authentication',
            'description' => 'Create register, login and logout endpoints.',
            'priority' => 'high',
            'status' => 'todo',
            'due_date' => now()->addDays(2)->toDateTimeString(),
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.project_id', $project->id)
            ->assertJsonPath('data.title', 'Implement Authentication')
            ->assertJsonPath('data.priority', 'high')
            ->assertJsonPath('data.status', 'todo');

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'title' => 'Implement Authentication',
            'priority' => 'high',
            'status' => 'todo',
        ]);
    }

    public function test_task_creation_requires_valid_data(): void
    {
        $user = $this->authenticate();

        $project = Project::factory()->for($user)->create();

        $response = $this->postJson(
            "/api/v1/projects/{$project->id}/tasks",
            []
        );

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'title',
                'priority',
                'status',
                'due_date',
            ]);
    }

    public function test_user_cannot_create_task_inside_another_users_project(): void
    {
        $this->authenticate();

        $otherProject = Project::factory()->create();

        $response = $this->postJson(
            "/api/v1/projects/{$otherProject->id}/tasks",
            [
                'title' => 'Unauthorized Task',
                'priority' => 'high',
                'status' => 'todo',
                'due_date' => now()->addDay()->toDateTimeString(),
            ]
        );

        $response->assertForbidden();

        $this->assertDatabaseMissing('tasks', [
            'project_id' => $otherProject->id,
            'title' => 'Unauthorized Task',
        ]);
    }

    public function test_user_can_filter_tasks_by_status_priority_and_title(): void
    {
        $user = $this->authenticate();

        $project = Project::factory()->for($user)->create();

        Task::factory()->for($project)->create([
            'title' => 'Implement Authentication API',
            'status' => 'in_progress',
            'priority' => 'high',
        ]);

        Task::factory()->for($project)->create([
            'title' => 'Write Documentation',
            'status' => 'todo',
            'priority' => 'high',
        ]);

        Task::factory()->for($project)->create([
            'title' => 'Authentication Tests',
            'status' => 'done',
            'priority' => 'low',
        ]);

        Task::factory()->for($project)->create([
            'title' => 'Deploy Application',
            'status' => 'in_progress',
            'priority' => 'medium',
        ]);

        $response = $this->getJson(
            "/api/v1/projects/{$project->id}/tasks"
            .'?status=in_progress'
            .'&priority=high'
            .'&search=authentication'
        );

        $response
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Implement Authentication API')
            ->assertJsonPath('data.0.status', 'in_progress')
            ->assertJsonPath('data.0.priority', 'high');
    }

    public function test_tasks_are_paginated(): void
    {
        $user = $this->authenticate();

        $project = Project::factory()->for($user)->create();

        Task::factory()
            ->count(5)
            ->for($project)
            ->create();

        $response = $this->getJson(
            "/api/v1/projects/{$project->id}/tasks?per_page=2&page=1"
        );

        $response
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('meta.per_page', 2)
            ->assertJsonPath('meta.total', 5)
            ->assertJsonStructure([
                'data',
                'links',
                'meta',
                'success',
                'message',
            ]);
    }

    public function test_scoped_binding_prevents_accessing_task_through_another_project(): void
    {
        $user = $this->authenticate();

        $firstProject = Project::factory()->for($user)->create();
        $secondProject = Project::factory()->for($user)->create();

        $task = Task::factory()->for($secondProject)->create();

        $response = $this->getJson(
            "/api/v1/projects/{$firstProject->id}/tasks/{$task->id}"
        );

        $response->assertNotFound();
    }

    public function test_user_can_update_his_task(): void
    {
        $user = $this->authenticate();

        $project = Project::factory()->for($user)->create();

        $task = Task::factory()->for($project)->create([
            'status' => 'todo',
            'priority' => 'medium',
        ]);

        $response = $this->patchJson(
            "/api/v1/projects/{$project->id}/tasks/{$task->id}",
            [
                'title' => 'Updated Task',
                'status' => 'in_progress',
                'priority' => 'high',
            ]
        );

        $response
            ->assertOk()
            ->assertJsonPath('data.title', 'Updated Task')
            ->assertJsonPath('data.status', 'in_progress')
            ->assertJsonPath('data.priority', 'high');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Task',
            'status' => 'in_progress',
            'priority' => 'high',
        ]);
    }

    public function test_changing_due_date_resets_notification_timestamps(): void
    {
        $user = $this->authenticate();

        $project = Project::factory()->for($user)->create();

        $task = Task::factory()->for($project)->create([
            'due_date' => now()->addDay(),
            'reminder_notified_at' => now(),
            'overdue_notified_at' => now(),
        ]);

        $newDueDate = now()->addDays(5)->startOfMinute();

        $response = $this->patchJson(
            "/api/v1/projects/{$project->id}/tasks/{$task->id}",
            [
                'due_date' => $newDueDate->toDateTimeString(),
            ]
        );

        $response->assertOk();

        $task->refresh();

        $this->assertNull($task->reminder_notified_at);
        $this->assertNull($task->overdue_notified_at);
        $this->assertTrue($task->due_date->equalTo($newDueDate));
    }

    public function test_user_can_soft_delete_his_task(): void
    {
        $user = $this->authenticate();

        $project = Project::factory()->for($user)->create();
        $task = Task::factory()->for($project)->create();

        $response = $this->deleteJson(
            "/api/v1/projects/{$project->id}/tasks/{$task->id}"
        );

        $response->assertNoContent();

        $this->assertSoftDeleted('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_user_cannot_update_another_users_task(): void
    {
        $this->authenticate();

        $otherUser = User::factory()->create();
        $project = Project::factory()->for($otherUser)->create();
        $task = Task::factory()->for($project)->create();

        $response = $this->patchJson(
            "/api/v1/projects/{$project->id}/tasks/{$task->id}",
            [
                'title' => 'Unauthorized Update',
            ]
        );

        $response->assertForbidden();
    }
}

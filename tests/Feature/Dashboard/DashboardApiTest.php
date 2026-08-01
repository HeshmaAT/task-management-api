<?php

namespace Tests\Feature\Dashboard;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TestCase;

class DashboardApiTest extends TestCase
{
    use AuthenticatesApiUsers, RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_dashboard_returns_correct_statistics_for_authenticated_user(): void
    {
        Carbon::setTestNow('2026-08-01 09:00:00');

        $user = $this->authenticate();

        $firstActiveProject = Project::factory()->for($user)->active()->create();
        $secondActiveProject = Project::factory()->for($user)->active()->create();
        $completedProject = Project::factory()->for($user)->completed()->create();
        Project::factory()->for($user)->archived()->create();

        Task::factory()->for($firstActiveProject)->done()->create([
            'due_date' => now()->subDay(),
        ]);

        Task::factory()->for($firstActiveProject)->done()->create([
            'due_date' => now()->addDay(),
        ]);

        Task::factory()->for($firstActiveProject)->todo()->create([
            'due_date' => now()->addDay(),
        ]);

        Task::factory()->for($secondActiveProject)->todo()->create([
            'due_date' => now()->subHour(),
        ]);

        Task::factory()->for($completedProject)->inProgress()->create([
            'due_date' => now()->addDay(),
        ]);

        Task::factory()->for($completedProject)->inProgress()->create([
            'due_date' => now()->subHours(2),
        ]);

        $deletedTask = Task::factory()->for($firstActiveProject)->create();
        $deletedTask->delete();

        $deletedProject = Project::factory()->for($user)->active()->create();
        $deletedProject->delete();

        $otherUser = User::factory()->create();
        $otherProject = Project::factory()->for($otherUser)->active()->create();
        Task::factory()->count(5)->for($otherProject)->create();

        $response = $this->getJson('/api/v1/dashboard');

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.total_projects', 4)
            ->assertJsonPath('data.active_projects', 2)
            ->assertJsonPath('data.total_tasks', 6)
            ->assertJsonPath('data.completed_tasks', 2)
            ->assertJsonPath('data.pending_tasks', 4)
            ->assertJsonPath('data.overdue_tasks', 2);
    }

    public function test_normal_user_cannot_access_admin_dashboard(): void
    {
        $this->authenticate();

        $response = $this->getJson('/api/v1/admin/dashboard');

        $response
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }

    public function test_admin_can_access_global_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->authenticate($admin);

        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();

        $firstProject = Project::factory()->for($firstUser)->active()->create();
        $secondProject = Project::factory()->for($secondUser)->completed()->create();

        Task::factory()->for($firstProject)->todo()->create([
            'due_date' => now()->addDay(),
        ]);

        Task::factory()->for($secondProject)->done()->create();

        $response = $this->getJson('/api/v1/admin/dashboard');

        $response
            ->assertOk()
            ->assertJsonPath('data.total_projects', 2)
            ->assertJsonPath('data.active_projects', 1)
            ->assertJsonPath('data.total_tasks', 2)
            ->assertJsonPath('data.completed_tasks', 1)
            ->assertJsonPath('data.pending_tasks', 1);
    }
}

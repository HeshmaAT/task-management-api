<?php

namespace App\Services\Dashboard;

use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class GetDashboardStatisticsService
{
    public function handle(User $user): array
    {
        $projectsQuery = $user->projects();

        $tasksQuery = Task::query()
            ->whereHas('project', function (Builder $query) use ($user) {
                $query->where('user_id', $user->id);
            });

        return [
            'total_projects' => (clone $projectsQuery)->count(),

            'active_projects' => (clone $projectsQuery)
                ->where('status', ProjectStatus::ACTIVE->value)
                ->count(),

            'total_tasks' => (clone $tasksQuery)->count(),

            'completed_tasks' => (clone $tasksQuery)
                ->where('status', TaskStatus::DONE->value)
                ->count(),

            'pending_tasks' => (clone $tasksQuery)
                ->whereIn('status', [
                    TaskStatus::TODO->value,
                    TaskStatus::IN_PROGRESS->value,
                ])
                ->count(),

            'overdue_tasks' => (clone $tasksQuery)
                ->where('status', '!=', TaskStatus::DONE->value)
                ->where('due_date', '<', now())
                ->count(),
        ];
    }
}

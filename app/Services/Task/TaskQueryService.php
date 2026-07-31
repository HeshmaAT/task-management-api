<?php

namespace App\Services\Task;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskQueryService
{
    public function paginateForProject(Project $project, array $filters): LengthAwarePaginator
    {
        $query = $project->tasks()
            ->latest();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (!empty($filters['search'])) {
            $query->where('title', 'like', '%'.$filters['search'].'%');
        }

        $perPage = $filters['per_page'] ?? 15;

        return $query
            ->paginate($perPage)
            ->appends($filters);
    }

    public function findForProject(Project $project, int $taskId): Task
    {
        return $project->tasks()->findOrFail($taskId);
    }
}

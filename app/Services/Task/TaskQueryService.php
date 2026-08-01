<?php

namespace App\Services\Task;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskQueryService
{
    public function __construct(
        private readonly ApplyTaskFiltersService $applyTaskFiltersService
    ) {
    }

    public function paginateForProject(Project $project, array $filters): LengthAwarePaginator
    {
        $query = Task::query()
            ->whereBelongsTo($project)
            ->latest();

        $query = $this->applyTaskFiltersService->handle(
            query: $query,
            filters: $filters
        );

        return $query
            ->paginate($filters['per_page'] ?? 15)
            ->appends($filters);
    }

    public function findForProject(Project $project, int $taskId): Task
    {
        return Task::query()
            ->whereBelongsTo($project)
            ->findOrFail($taskId);
    }
}

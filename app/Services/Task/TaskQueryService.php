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
        $query = $this->applyTaskFiltersService->handle(
            query: $project->tasks()->latest(),
            filters: $filters
        );

        return $query
            ->paginate($filters['per_page'] ?? 15)
            ->appends($filters);
    }

    public function findForProject(Project $project, int $taskId): Task
    {
        /** @var Task */
        return $project->tasks()->findOrFail($taskId);
    }
}

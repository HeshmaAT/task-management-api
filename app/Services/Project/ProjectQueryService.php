<?php

namespace App\Services\Project;

use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProjectQueryService
{
    public function paginateForUser(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $user->projects()
            ->withCount('tasks')
            ->latest()
            ->paginate($perPage);
    }

    public function findForUser(User $user, int $projectId): Project
    {
        return $user->projects()
            ->withCount('tasks')
            ->findOrFail($projectId);
    }
}

<?php

namespace App\Services\Project;

use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProjectQueryService
{
    public function paginateForUser(User $user, int $perPage = 15, ?string $status = null): LengthAwarePaginator
    {
        return $user->projects()
            ->withCount('tasks')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage);
    }

    public function findForUser(User $user, int $projectId): Project
    {
        /** @var Project */
        return $user->projects()
            ->withCount('tasks')
            ->findOrFail($projectId);
    }
}

<?php

namespace App\QueryFilters\Task;

use App\Contracts\Task\TaskQueryFilter;
use Illuminate\Database\Eloquent\Builder;

class PriorityFilter implements TaskQueryFilter
{
    public function apply(Builder $query, array $filters): Builder
    {
        return $query->when(
            $filters['priority'] ?? null,
            fn (Builder $query, string $priority) => $query->where('priority', $priority)
        );
    }
}

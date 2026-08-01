<?php

namespace App\QueryFilters\Task;

use App\Contracts\Task\TaskQueryFilter;
use Illuminate\Database\Eloquent\Builder;

class StatusFilter implements TaskQueryFilter
{
    public function apply(Builder $query, array $filters): Builder
    {
        return $query->when(
            $filters['status'] ?? null,
            fn (Builder $query, string $status) => $query->where('status', $status)
        );
    }
}

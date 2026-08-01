<?php

namespace App\QueryFilters\Task;

use App\Contracts\Task\TaskQueryFilter;
use Illuminate\Database\Eloquent\Builder;

class TitleSearchFilter implements TaskQueryFilter
{
    public function apply(Builder $query, array $filters): Builder
    {
        return $query->when(
            $filters['search'] ?? null,
            fn (Builder $query, string $search) => $query->where('title', 'like', "%{$search}%")
        );
    }
}

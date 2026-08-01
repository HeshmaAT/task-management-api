<?php

namespace App\Services\Task;

use App\Contracts\Task\TaskQueryFilter;
use Illuminate\Database\Eloquent\Builder;

class ApplyTaskFiltersService
{
    public function __construct(private readonly iterable $taskFilters)
    {
    }

    public function handle(Builder $query, array $filters): Builder
    {
        foreach ($this->taskFilters as $filter) {
            if ($filter instanceof TaskQueryFilter) {
                $query = $filter->apply($query, $filters);
            }
        }

        return $query;
    }
}

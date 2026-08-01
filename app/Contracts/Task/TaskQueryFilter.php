<?php

namespace App\Contracts\Task;

use Illuminate\Database\Eloquent\Builder;

interface TaskQueryFilter
{
    public function apply(Builder $query, array $filters): Builder;
}

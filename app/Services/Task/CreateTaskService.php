<?php

namespace App\Services\Task;

use App\Models\Project;
use App\Models\Task;

class CreateTaskService
{
    public function handle(Project $project, array $data): Task
    {
        return $project->tasks()->create($data);
    }
}

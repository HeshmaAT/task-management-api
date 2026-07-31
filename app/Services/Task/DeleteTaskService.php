<?php

namespace App\Services\Task;

use App\Models\Task;

class DeleteTaskService
{
    public function handle(Task $task): void
    {
        $task->delete();
    }
}

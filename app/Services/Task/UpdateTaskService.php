<?php

namespace App\Services\Task;

use App\Models\Task;
use Carbon\Carbon;

class UpdateTaskService
{
    public function handle(Task $task, array $data): Task
    {
        if (isset($data['due_date']) && !$task->due_date->equalTo(Carbon::parse($data['due_date']))) {
            $data['reminder_notified_at'] = null;
            $data['overdue_notified_at'] = null;
        }

        $task->update($data);

        return $task->refresh();
    }
}

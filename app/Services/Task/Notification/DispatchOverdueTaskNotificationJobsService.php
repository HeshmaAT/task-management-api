<?php

namespace App\Services\Task\Notification;

use App\Enums\TaskStatus;
use App\Jobs\Task\SendTaskOverdueNotificationJob;
use App\Models\Task;

class DispatchOverdueTaskNotificationJobsService
{
    public function handle(): int
    {
        $now = now();
        $dispatchedJobs = 0;

        Task::query()
            ->where('status', '!=', TaskStatus::DONE->value)
            ->whereNull('overdue_notified_at')
            ->where('due_date', '<=', $now)
            ->whereHas('project.user')
            ->select('id')
            ->lazyById(200)
            ->each(function (Task $task) use (&$dispatchedJobs): void {
                SendTaskOverdueNotificationJob::dispatch($task->id);

                $dispatchedJobs++;
            });

        return $dispatchedJobs;
    }
}

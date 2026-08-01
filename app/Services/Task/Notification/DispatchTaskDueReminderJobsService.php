<?php

namespace App\Services\Task\Notification;

use App\Enums\TaskStatus;
use App\Jobs\Task\SendTaskDueReminderJob;
use App\Models\Task;

class DispatchTaskDueReminderJobsService
{
    public function handle(): int
    {
        $now = now();
        $reminderLimit = $now->copy()->addDay();
        $dispatchedJobs = 0;

        Task::query()
            ->where('status', '!=', TaskStatus::DONE->value)
            ->whereNull('reminder_notified_at')
            ->where('due_date', '>', $now)
            ->where('due_date', '<=', $reminderLimit)
            ->whereHas('project.user')
            ->select('id')
            ->lazyById(200)
            ->each(function (Task $task) use (&$dispatchedJobs): void {
                SendTaskDueReminderJob::dispatch($task->id);

                $dispatchedJobs++;
            });

        return $dispatchedJobs;
    }
}

<?php

namespace App\Jobs\Task;

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Notifications\Task\TaskOverdueNotification;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendTaskOverdueNotificationJob implements ShouldQueue, ShouldBeUnique
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60;

    public int $uniqueFor = 3600;

    public function __construct(public readonly int $taskId)
    {
    }

    public function uniqueId(): string
    {
        return "task-overdue-notification:{$this->taskId}";
    }

    public function backoff(): array
    {
        return [60, 300, 900];
    }

    public function handle(): void
    {
        $task = Task::query()
            ->with('project.user')
            ->find($this->taskId);

        if (!$task || $task->overdue_notified_at !== null) {
            return;
        }

        if ($task->status === TaskStatus::DONE) {
            return;
        }

        if ($task->due_date->gt(now())) {
            return;
        }

        $user = $task->project?->user;

        if (!$user || !$user->email) {
            return;
        }

        $user->notify(new TaskOverdueNotification($task));

        $task->forceFill([
            'overdue_notified_at' => now(),
        ])->save();
    }
}

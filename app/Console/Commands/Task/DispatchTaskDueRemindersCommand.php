<?php

namespace App\Console\Commands\Task;

use App\Services\Task\Notification\DispatchTaskDueReminderJobsService;
use Illuminate\Console\Command;

class DispatchTaskDueRemindersCommand extends Command
{
    protected $signature = 'tasks:dispatch-due-reminders';

    protected $description = 'Dispatch reminder jobs for incomplete tasks due within the next 24 hours.';

    public function handle(DispatchTaskDueReminderJobsService $service): int
    {
        $dispatchedJobs = $service->handle();

        $this->info("{$dispatchedJobs} task reminder job(s) dispatched.");

        return self::SUCCESS;
    }
}

<?php

namespace App\Console\Commands\Task;

use App\Services\Task\Notification\DispatchOverdueTaskNotificationJobsService;
use Illuminate\Console\Command;

class DispatchOverdueTaskNotificationsCommand extends Command
{
    protected $signature = 'tasks:dispatch-overdue-notifications';

    protected $description = 'Dispatch notification jobs for overdue incomplete tasks.';

    public function handle(DispatchOverdueTaskNotificationJobsService $service): int
    {
        $dispatchedJobs = $service->handle();

        $this->info("{$dispatchedJobs} overdue task notification job(s) dispatched.");

        return self::SUCCESS;
    }
}

<?php

namespace Tests\Feature\Notification;

use App\Jobs\Task\SendTaskDueReminderJob;
use App\Jobs\Task\SendTaskOverdueNotificationJob;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\Task\TaskDueReminderNotification;
use App\Notifications\Task\TaskOverdueNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class TaskNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_due_reminder_command_only_dispatches_eligible_tasks(): void
    {
        Carbon::setTestNow('2026-08-01 09:00:00');

        Queue::fake();

        $user = User::factory()->create();

        $project = Project::factory()
            ->for($user)
            ->create();

        $eligibleTask = Task::factory()
            ->for($project)
            ->todo()
            ->create([
                'due_date' => now()->addHours(6),
                'reminder_notified_at' => null,
            ]);

        Task::factory()
            ->for($project)
            ->todo()
            ->create([
                'due_date' => now()->addDays(2),
                'reminder_notified_at' => null,
            ]);

        Task::factory()
            ->for($project)
            ->done()
            ->create([
                'due_date' => now()->addHours(6),
                'reminder_notified_at' => null,
            ]);

        Task::factory()
            ->for($project)
            ->todo()
            ->create([
                'due_date' => now()->addHours(6),
                'reminder_notified_at' => now()->subHour(),
            ]);

        Task::factory()
            ->for($project)
            ->todo()
            ->create([
                'due_date' => now()->subHour(),
                'reminder_notified_at' => null,
            ]);

        $this->artisan('tasks:dispatch-due-reminders')
            ->expectsOutput('1 task reminder job(s) dispatched.')
            ->assertSuccessful();

        Queue::assertPushed(SendTaskDueReminderJob::class, 1);

        Queue::assertPushed(
            SendTaskDueReminderJob::class,
            fn (SendTaskDueReminderJob $job): bool => $job->taskId === $eligibleTask->id
        );

        Queue::assertNotPushed(SendTaskOverdueNotificationJob::class);
    }

    public function test_overdue_command_only_dispatches_eligible_tasks(): void
    {
        Carbon::setTestNow('2026-08-01 09:00:00');

        Queue::fake();

        $user = User::factory()->create();

        $project = Project::factory()
            ->for($user)
            ->create();

        $eligibleTask = Task::factory()
            ->for($project)
            ->inProgress()
            ->create([
                'due_date' => now()->subHour(),
                'overdue_notified_at' => null,
            ]);

        Task::factory()
            ->for($project)
            ->todo()
            ->create([
                'due_date' => now()->addHour(),
                'overdue_notified_at' => null,
            ]);

        Task::factory()
            ->for($project)
            ->done()
            ->create([
                'due_date' => now()->subHour(),
                'overdue_notified_at' => null,
            ]);

        Task::factory()
            ->for($project)
            ->todo()
            ->create([
                'due_date' => now()->subHour(),
                'overdue_notified_at' => now()->subMinutes(30),
            ]);

        $this->artisan('tasks:dispatch-overdue-notifications')
            ->expectsOutput('1 overdue task notification job(s) dispatched.')
            ->assertSuccessful();

        Queue::assertPushed(SendTaskOverdueNotificationJob::class, 1);

        Queue::assertPushed(
            SendTaskOverdueNotificationJob::class,
            fn (SendTaskOverdueNotificationJob $job): bool => $job->taskId === $eligibleTask->id
        );

        Queue::assertNotPushed(SendTaskDueReminderJob::class);
    }

    public function test_due_reminder_job_sends_notification_and_marks_task(): void
    {
        Carbon::setTestNow('2026-08-01 09:00:00');

        Notification::fake();

        $user = User::factory()->create();

        $project = Project::factory()
            ->for($user)
            ->create();

        $task = Task::factory()
            ->for($project)
            ->todo()
            ->create([
                'due_date' => now()->addHours(5),
                'reminder_notified_at' => null,
            ]);

        $job = new SendTaskDueReminderJob($task->id);

        $job->handle();

        Notification::assertSentTo(
            $user,
            TaskDueReminderNotification::class
        );

        $task->refresh();

        $this->assertNotNull($task->reminder_notified_at);
        $this->assertTrue(
            $task->reminder_notified_at->equalTo(now())
        );
    }

    public function test_overdue_job_sends_notification_and_marks_task(): void
    {
        Carbon::setTestNow('2026-08-01 09:00:00');

        Notification::fake();

        $user = User::factory()->create();

        $project = Project::factory()
            ->for($user)
            ->create();

        $task = Task::factory()
            ->for($project)
            ->inProgress()
            ->create([
                'due_date' => now()->subHour(),
                'overdue_notified_at' => null,
            ]);

        $job = new SendTaskOverdueNotificationJob($task->id);

        $job->handle();

        Notification::assertSentTo(
            $user,
            TaskOverdueNotification::class
        );

        $task->refresh();

        $this->assertNotNull($task->overdue_notified_at);
        $this->assertTrue(
            $task->overdue_notified_at->equalTo(now())
        );
    }

    public function test_due_reminder_job_does_not_notify_completed_task(): void
    {
        Carbon::setTestNow('2026-08-01 09:00:00');

        Notification::fake();

        $user = User::factory()->create();

        $project = Project::factory()
            ->for($user)
            ->create();

        $task = Task::factory()
            ->for($project)
            ->done()
            ->create([
                'due_date' => now()->addHours(5),
                'reminder_notified_at' => null,
            ]);

        $job = new SendTaskDueReminderJob($task->id);

        $job->handle();

        Notification::assertNothingSent();

        $this->assertNull(
            $task->fresh()->reminder_notified_at
        );
    }

    public function test_overdue_job_does_not_notify_completed_task(): void
    {
        Carbon::setTestNow('2026-08-01 09:00:00');

        Notification::fake();

        $user = User::factory()->create();

        $project = Project::factory()
            ->for($user)
            ->create();

        $task = Task::factory()
            ->for($project)
            ->done()
            ->create([
                'due_date' => now()->subHour(),
                'overdue_notified_at' => null,
            ]);

        $job = new SendTaskOverdueNotificationJob($task->id);

        $job->handle();

        Notification::assertNothingSent();

        $this->assertNull(
            $task->fresh()->overdue_notified_at
        );
    }

    public function test_due_reminder_job_does_not_send_duplicate_notification(): void
    {
        Carbon::setTestNow('2026-08-01 09:00:00');

        Notification::fake();

        $user = User::factory()->create();

        $project = Project::factory()
            ->for($user)
            ->create();

        $task = Task::factory()
            ->for($project)
            ->todo()
            ->create([
                'due_date' => now()->addHours(5),
                'reminder_notified_at' => now()->subHour(),
            ]);

        $job = new SendTaskDueReminderJob($task->id);

        $job->handle();

        Notification::assertNothingSent();

        $this->assertTrue(
            $task->fresh()->reminder_notified_at->equalTo(
                now()->subHour()
            )
        );
    }

    public function test_overdue_job_does_not_send_duplicate_notification(): void
    {
        Carbon::setTestNow('2026-08-01 09:00:00');

        Notification::fake();

        $user = User::factory()->create();

        $project = Project::factory()
            ->for($user)
            ->create();

        $task = Task::factory()
            ->for($project)
            ->inProgress()
            ->create([
                'due_date' => now()->subHour(),
                'overdue_notified_at' => now()->subMinutes(30),
            ]);

        $job = new SendTaskOverdueNotificationJob($task->id);

        $job->handle();

        Notification::assertNothingSent();

        $this->assertTrue(
            $task->fresh()->overdue_notified_at->equalTo(
                now()->subMinutes(30)
            )
        );
    }
}

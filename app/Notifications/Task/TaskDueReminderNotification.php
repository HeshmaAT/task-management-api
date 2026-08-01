<?php

namespace App\Notifications\Task;

use App\Models\Task;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskDueReminderNotification extends Notification
{
    public function __construct(private readonly Task $task)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $dueDate = $this->task->due_date
            ->timezone(config('app.timezone'))
            ->format('Y-m-d H:i');

        return (new MailMessage)
            ->subject("Task Reminder: {$this->task->title}")
            ->greeting("Hello {$notifiable->name},")
            ->line('This is a reminder that one of your tasks is due within the next 24 hours.')
            ->line("Project: {$this->task->project->name}")
            ->line("Task: {$this->task->title}")
            ->line("Priority: {$this->task->priority->value}")
            ->line("Current status: {$this->task->status->value}")
            ->line("Due date: {$dueDate}")
            ->line('Please review and complete the task before its due date.');
    }
}

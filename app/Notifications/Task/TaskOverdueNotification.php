<?php

namespace App\Notifications\Task;

use App\Models\Task;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskOverdueNotification extends Notification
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
            ->error()
            ->subject("Overdue Task: {$this->task->title}")
            ->greeting("Hello {$notifiable->name},")
            ->line('One of your tasks has passed its due date and is still incomplete.')
            ->line("Project: {$this->task->project->name}")
            ->line("Task: {$this->task->title}")
            ->line("Priority: {$this->task->priority->value}")
            ->line("Current status: {$this->task->status->value}")
            ->line("Due date: {$dueDate}")
            ->line('Please review the task and update its status as soon as possible.');
    }
}

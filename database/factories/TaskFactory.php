<?php

namespace Database\Factories;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->optional()->paragraph(),
            'priority' => fake()->randomElement([
                TaskPriority::LOW->value,
                TaskPriority::MEDIUM->value,
                TaskPriority::HIGH->value,
            ]),
            'status' => fake()->randomElement([
                TaskStatus::TODO->value,
                TaskStatus::IN_PROGRESS->value,
                TaskStatus::DONE->value,
            ]),
            'due_date' => fake()->dateTimeBetween('now', '+30 days'),
            'reminder_notified_at' => null,
            'overdue_notified_at' => null,
        ];
    }

    public function todo(): static
    {
        return $this->state(fn () => [
            'status' => TaskStatus::TODO->value,
        ]);
    }

    public function inProgress(): static
    {
        return $this->state(fn () => [
            'status' => TaskStatus::IN_PROGRESS->value,
        ]);
    }

    public function done(): static
    {
        return $this->state(fn () => [
            'status' => TaskStatus::DONE->value,
        ]);
    }

    public function lowPriority(): static
    {
        return $this->state(fn () => [
            'priority' => TaskPriority::LOW->value,
        ]);
    }

    public function mediumPriority(): static
    {
        return $this->state(fn () => [
            'priority' => TaskPriority::MEDIUM->value,
        ]);
    }

    public function highPriority(): static
    {
        return $this->state(fn () => [
            'priority' => TaskPriority::HIGH->value,
        ]);
    }

    public function dueTomorrow(): static
    {
        return $this->state(fn () => [
            'status' => TaskStatus::TODO->value,
            'due_date' => now()->addDay(),
            'reminder_notified_at' => null,
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn () => [
            'status' => TaskStatus::IN_PROGRESS->value,
            'due_date' => now()->subDay(),
            'overdue_notified_at' => null,
        ]);
    }

    public function reminderSent(): static
    {
        return $this->state(fn () => [
            'due_date' => now()->addDay(),
            'reminder_notified_at' => now(),
        ]);
    }

    public function overdueNotified(): static
    {
        return $this->state(fn () => [
            'status' => TaskStatus::IN_PROGRESS->value,
            'due_date' => now()->subDay(),
            'overdue_notified_at' => now(),
        ]);
    }
}

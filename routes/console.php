<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('tasks:dispatch-due-reminders')
    ->everyFifteenMinutes()
    ->withoutOverlapping(30);

Schedule::command('tasks:dispatch-overdue-notifications')
    ->everyFifteenMinutes()
    ->withoutOverlapping(30);

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('app:send-event-reminders')
    ->everyMinute()
    ->appendOutputTo(storage_path('logs/events-reminder.log'));

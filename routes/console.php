<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Scheduler man
Schedule::command('vendors:check-expired')
    ->dailyAt('00:00')
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/expired-vendors.log'));

Schedule::command('vendor:check-expired')->daily();
Schedule::command('dashboard:refresh-cache')->everyFiveMinutes();
Schedule::command('backup:run')->daily()->at('01:00');
Schedule::command('log:clear')->weekly();
// for development 
if (app()->environment('local')) {
    Schedule::command('vendors:check-expired')->everyMinute();
}
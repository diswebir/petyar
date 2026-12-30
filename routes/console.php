<?php
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
// cPanel cron runs `schedule:run` every 5 minutes; heartbeat proves it is alive.
Schedule::command('petyar:cron-heartbeat')->everyFiveMinutes();

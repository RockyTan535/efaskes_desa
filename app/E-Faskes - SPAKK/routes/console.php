<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// FR-41: cancel pemesanan whose pickup deadline has passed. Needs one cron / Task Scheduler
// entry that runs "php artisan schedule:run" every minute (NFR-07).
Schedule::command('pemesanan:batalkan-kedaluwarsa')
    ->everyFiveMinutes()
    ->withoutOverlapping();

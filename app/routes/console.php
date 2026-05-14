<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Historia diaria automática a las 08:00
Schedule::command('content:generate --format=story')->dailyAt('08:00');

// Feed martes y jueves a las 18:00
Schedule::command('content:generate --format=feed')->cron('0 18 * * 2,4');

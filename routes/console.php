<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Every Minute


// Every Five Minutes
Schedule::command('useless-facts:fetch')->everyFiveMinutes();

// Every Hour
Schedule::command('cloudflare:fetch-zones')->hourly();
Schedule::command('wp-umbrella-projects:fetch')->hourly();
Schedule::command('holiday:dispatch-info-jobs')->hourly()->withoutOverlapping();

// Every Day
Schedule::command('gridpane:fetch-servers')->dailyAt('01:00');
Schedule::command('gridpane:fetch-system-users')->dailyAt('01:30');
Schedule::command('gridpane:fetch-sites')->dailyAt('02:00');
Schedule::command('holiday-api:fetch-holidays')->dailyAt('02:30');

// Every Week


// Every Month


// Every Year

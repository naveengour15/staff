<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

\Illuminate\Support\Facades\Schedule::command('app:auto-clock-out')->dailyAt('23:59');

Schedule::command('emi:sync-fsr-emi-pending-customer')->everyThirtyMinutes();
Schedule::command('emi:sync-fsr-emi-paid-customer')->everyThirtyMinutes();
Schedule::command('emi:sync-client')->dailyAt('23:00');
Schedule::command('emi-send:send-fsr-emi-pending-whatsapp-messages')->everyMinute();
Schedule::command('log:clear')->daily();

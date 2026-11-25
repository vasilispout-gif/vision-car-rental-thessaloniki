<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Fleet reminders (ΚΤΕΟ, insurance, service). Sent on Mondays with the full list,
| and on other days only when something reaches 30, 7, 1 or 0 days, or is overdue by km.
| On cPanel: Cron Jobs → once a day → php /home/USER/vision/artisan schedule:run
*/
Artisan::command('vision:reminders {--force : Send even if nothing new is due today}', function () {
    $items = \App\Models\VehicleUnit::allDue();
    $milestone = $items->contains(fn ($i) => in_array($i['days'], [30, 7, 1, 0], true) || ($i['days'] === null && $i['level'] === 'overdue'));
    if ($items->isEmpty() || (! $this->option('force') && ! now()->isMonday() && ! $milestone)) {
        $this->info('Nothing to send.');

        return;
    }
    $to = \App\Models\Setting::get('notify_email') ?: \App\Models\Setting::get('email');
    if (! $to) {
        $this->warn('No notification email set.');

        return;
    }
    \Illuminate\Support\Facades\Mail::to($to)->send(new \App\Mail\FleetReminders($items));
    $this->info("Sent {$items->count()} reminders to {$to}.");
})->purpose('Email ΚΤΕΟ / insurance / service reminders to the office');

\Illuminate\Support\Facades\Schedule::command('vision:reminders')->dailyAt('08:00');

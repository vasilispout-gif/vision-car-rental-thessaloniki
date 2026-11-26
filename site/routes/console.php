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

/*
| Turns every JPG/PNG photo into WebP (large + small "-sm" version for cards).
| Safe to run again: files that are already WebP are skipped. Photos uploaded
| from the admin are converted automatically, so this is only needed once.
*/
Artisan::command('vision:images', function () {
    $opt = \App\Support\ImageOptimizer::class;
    $done = 0;
    $before = $after = 0;
    $size = fn ($f) => is_file($f) ? filesize($f) : 0;

    // Fleet photos: large 1400px + small 560px for cards.
    foreach (glob(public_path('images/fleet/*.{jpg,jpeg,png,JPG,JPEG,PNG}'), GLOB_BRACE) as $f) {
        $before += $size($f);
        $w = $opt::toWebp($f, 1400, 560);
        $after += $size($w) + $size(preg_replace('/\.webp$/', '-sm.webp', $w));
        $done++;
    }
    // Paths in the database follow the new files.
    foreach (\App\Models\VehiclePhoto::all() as $p) {
        $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $p->path);
        if ($webp !== $p->path && is_file(public_path($webp))) {
            $p->update(['path' => $webp]);
        }
    }

    // Site photos: hero 1920px, gallery with thumbnails, the rest 1300px.
    // h-sunset.jpg is kept as JPG too, for link previews (og:image).
    foreach (glob(public_path('images/site/*.jpg')) as $f) {
        $name = basename($f, '.jpg');
        $before += $size($f);
        $keep = $name === 'h-sunset';
        [$max, $sm] = match ($name[0].$name[1]) {
            'h-' => [1920, null],
            'g-' => [1100, 480],
            default => [1300, null],
        };
        $w = $opt::toWebp($f, $max, $sm, ! $keep);
        $after += $size($w) + ($sm ? $size(preg_replace('/\.webp$/', '-sm.webp', $w)) : 0);
        $done++;
    }
    // Logo: WebP for the site, PNG stays for e-mails (Outlook cannot show WebP).
    if (is_file(public_path('images/logo.png')) && ! is_file(public_path('images/logo.webp'))) {
        $opt::toWebp(public_path('images/logo.png'), 680, null, false);
    }

    $this->info(sprintf('%d photos: %.1f MB → %.1f MB', $done, $before / 1048576, $after / 1048576));
})->purpose('Convert site and fleet photos to WebP');

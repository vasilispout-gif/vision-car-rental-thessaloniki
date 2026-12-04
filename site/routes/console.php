<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Fleet reminders (ΚΤΕΟ, insurance, service). Sent on Mondays with the full list,
| and on other days only when something reaches 30, 7, 1 or 0 days, or is overdue by km.
| Runs from cron.php at 08:00.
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

/*
| Automatic update after each upload from GitHub (cPanel has no SSH).
| GitHub uploads the new code together with the file DEPLOY_VERSION; the cron job
| (cron.php, every 5 minutes) runs this command, which notices the new version and
| finishes the update: database changes (migrations), caches. Customer, booking and
| price data are never touched. Safe to run again: nothing happens if the version
| was already applied. Log: storage/logs/deploy.log
|
| The cron job itself is described in cron.php.
*/
Artisan::command('vision:deploy {--force : Run even if this version was already applied}', function () {
    $versionFile = base_path('DEPLOY_VERSION');
    $doneFile = storage_path('app/deployed-version');
    $log = fn (string $msg) => file_put_contents(storage_path('logs/deploy.log'), now()->format('Y-m-d H:i:s').'  '.$msg."\n", FILE_APPEND);

    foreach (['app/public', 'app/private', 'framework/cache/data', 'framework/sessions', 'framework/views', 'logs'] as $dir) {
        if (! is_dir(storage_path($dir))) {
            mkdir(storage_path($dir), 0775, true);
        }
    }

    // First run on a new server: create the encryption key if .env has none.
    $env = base_path('.env');
    if (is_file($env) && preg_match('/^APP_KEY=[ \t]*$/m', file_get_contents($env))) {
        file_put_contents($env, preg_replace('/^APP_KEY=[ \t]*$/m', 'APP_KEY=base64:'.base64_encode(random_bytes(32)), file_get_contents($env)));
        $log('APP_KEY created');
        $this->info('APP_KEY created. Run again to finish.');

        return;   // the new key is read on the next run
    }

    // .env edited in the File Manager (e.g. APP_ENV=production): the cached settings are rebuilt
    // within 5 minutes, without waiting for the next update from GitHub.
    $envHashFile = storage_path('app/env-hash');
    $envHash = is_file($env) ? sha1_file($env) : '';
    $envChanged = is_file($envHashFile) && trim(file_get_contents($envHashFile)) !== $envHash;

    $version = is_file($versionFile) ? trim(file_get_contents($versionFile)) : 'local';
    $done = is_file($doneFile) ? trim(file_get_contents($doneFile)) : '';
    if ($version === $done && ! $this->option('force')) {
        if ($envChanged) {
            $this->call('optimize:clear');
            $this->call('config:cache');
            $this->call('view:cache');
            file_put_contents($envHashFile, $envHash);
            $log('.env changed: settings reloaded');
            $this->info('.env changed: settings reloaded.');

            return;
        }
        if (! is_file($envHashFile)) {
            file_put_contents($envHashFile, $envHash);
        }
        $this->info("Up to date ({$version}).");

        return;
    }

    try {
        $this->call('migrate', ['--force' => true]);
        $this->call('optimize:clear');
        $this->call('config:cache');
        $this->call('view:cache');
        file_put_contents($doneFile, $version);
        file_put_contents($envHashFile, $envHash);
        $log("updated to {$version}");
        $this->info("Updated to {$version}.");
    } catch (\Throwable $e) {
        $log("FAILED {$version}: ".$e->getMessage());
        report($e);
        $this->error($e->getMessage());
    }
})->purpose('Finish an update uploaded from GitHub: migrations and caches');

\Illuminate\Support\Facades\Schedule::command('vision:deploy')->everyMinute()->withoutOverlapping();

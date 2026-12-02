<?php

/*
| Server cron job (cPanel has no SSH). cPanel → Cron Jobs → every 5 minutes:
|   /opt/alt/php83/usr/bin/php -d extension=mbstring.so /home/USER/vision/cron.php >/dev/null 2>&1
|   (CloudLinux PHP; on a server without CloudLinux: /opt/cpanel/ea-php83/root/usr/bin/php)
|
| 1. GitHub uploads the PHP libraries as one file, vendor.zip (thousands of small
|    files are too slow and unreliable over FTP). When a new vendor.zip arrives it is
|    unpacked into vendor/ here.
| 2. vision:deploy finishes an upload (migrations, caches).
| 3. At 08:00 the fleet reminders (ΚΤΕΟ, insurance, service) are e-mailed.
| Everything runs inside this PHP process, so it also works where the host blocks
| starting other programs. Log: storage/logs/deploy.log
*/

set_time_limit(0);
$base = __DIR__;
$logFile = $base.'/storage/logs/deploy.log';
@mkdir(dirname($logFile), 0775, true);
$log = function (string $msg) use ($logFile) {
    file_put_contents($logFile, date('Y-m-d H:i:s').'  '.$msg."\n", FILE_APPEND);
};

// One run at a time.
$lock = fopen($base.'/storage/cron.lock', 'c');
if (! $lock || ! flock($lock, LOCK_EX | LOCK_NB)) {
    exit(0);
}

$rrmdir = function (string $dir) use (&$rrmdir) {
    if (! is_dir($dir)) {
        return;
    }
    foreach (scandir($dir) as $f) {
        if ($f === '.' || $f === '..') {
            continue;
        }
        $p = $dir.'/'.$f;
        is_dir($p) && ! is_link($p) ? $rrmdir($p) : @unlink($p);
    }
    @rmdir($dir);
};

// 1. New libraries uploaded?
$zip = $base.'/vendor.zip';
$mark = $base.'/vendor/.zip-sha1';
if (is_file($zip)) {
    $hash = sha1_file($zip);
    if (! is_file($mark) || trim((string) file_get_contents($mark)) !== $hash) {
        $tmp = $base.'/vendor.unpack';
        $rrmdir($tmp);
        mkdir($tmp, 0775, true);
        try {
            if (class_exists(ZipArchive::class)) {
                $z = new ZipArchive;
                if ($z->open($zip) !== true || ! $z->extractTo($tmp)) {
                    throw new RuntimeException('cannot unpack vendor.zip');
                }
                $z->close();
            } else {
                (new PharData($zip))->extractTo($tmp, null, true);
            }
            if (! is_file($tmp.'/vendor/autoload.php')) {
                throw new RuntimeException('vendor.zip has no vendor/autoload.php');
            }
            file_put_contents($tmp.'/vendor/.zip-sha1', $hash);
            $rrmdir($base.'/vendor.old');
            if (is_dir($base.'/vendor')) {
                rename($base.'/vendor', $base.'/vendor.old');
            }
            rename($tmp.'/vendor', $base.'/vendor');
            $rrmdir($base.'/vendor.old');
            $rrmdir($tmp);
            $log('libraries unpacked ('.substr($hash, 0, 7).')');
        } catch (Throwable $e) {
            $rrmdir($tmp);
            $log('FAILED to unpack libraries: '.$e->getMessage());
        }
    }
}

if (! is_file($base.'/vendor/autoload.php') || ! is_file($base.'/.env')) {
    exit(0);   // not installed yet
}

// 2 + 3. Laravel commands, in this process.
require $base.'/vendor/autoload.php';
$app = require $base.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $kernel->call('vision:deploy');
    $now = Illuminate\Support\Carbon::now();
    if ($now->hour === 8 && $now->minute < 5) {
        $kernel->call('vision:reminders');
    }
} catch (Throwable $e) {
    $log('FAILED: '.$e->getMessage());
}

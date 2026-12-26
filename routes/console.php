<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;

/*
 * The server runs "php artisan schedule:run" every minute (see deploy/README.md).
 * The tasks run inside that process, because shared hosting often forbids starting new ones.
 */
$task = fn (string $command) => Schedule::call(fn () => Artisan::call($command))->name($command);

// Company settings shows when the tasks last ran.
Schedule::call(fn () => Cache::forever('scheduler_ran_at', now()->timestamp))->name('heartbeat')->everyMinute();

$task('leads:send-emails')->everyMinute()->withoutOverlapping(10);
$task('blog:publish-scheduled')->everyMinute();
$task('leads:delete-old-spam')->dailyAt('21:30');
$task('auth:clear-resets')->daily();

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('demo:reset', function (): void {
    $this->info('Resetting plumber-demo database...');
    Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true], $this->getOutput());
    Artisan::call('optimize:clear', [], $this->getOutput());
    $this->info('plumber-demo database reset complete.');
})->purpose('Wipe and re-seed the plumber-demo database with fresh dummy data');

Schedule::command('loyalty:expire-points')->daily();

Schedule::command('demo:reset')
    ->everyFourHours()
    ->withoutOverlapping()
    ->when(fn (): bool => (bool) env('DEMO_AUTO_RESET', true));

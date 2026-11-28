<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('resellers:deactivate-inactive --days=30 --grace=30')
    ->timezone('Asia/Dhaka')
    ->dailyAt('01:00')
    ->withoutOverlapping();

Schedule::command('daraz:sync-orders --minutes=15')
    ->timezone('Asia/Dhaka')
    ->everyFiveMinutes()
    ->withoutOverlapping();

Schedule::command('daraz:refresh-token')
    ->timezone('Asia/Dhaka')
    ->dailyAt('04:00')
    ->withoutOverlapping();

Schedule::command('wholesaler:sync')
    ->timezone('Asia/Dhaka')
    ->everyFiveMinutes()
    ->withoutOverlapping();

Schedule::command('routing:recalculate-health')
    ->timezone('Asia/Dhaka')
    ->everyTenMinutes()
    ->withoutOverlapping();

Schedule::command('routing:prune-api-logs --days=30')
    ->timezone('Asia/Dhaka')
    ->dailyAt('03:00')
    ->withoutOverlapping();

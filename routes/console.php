<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Automatically sync RSS feeds every 30 minutes without overlapping runs
Schedule::command('news:fetch-rss')
    ->everyThirtyMinutes()
    ->withoutOverlapping();

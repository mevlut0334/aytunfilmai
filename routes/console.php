<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Google onayı eksik kalan abonelikler saatte bir tekrar onaylanır.
Schedule::command('subscriptions:acknowledge')->hourly()->withoutOverlapping();

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\RefreshShopTokens;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule token refresh every hour
Schedule::job(new RefreshShopTokens)
    ->hourly()
    ->name('refresh-shop-tokens')
    ->withoutOverlapping();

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

// Schedule product catalog refresh daily at 3 AM
Schedule::call(function () {
    $shops = \App\Models\Shop::where('is_active', true)->get();
    foreach ($shops as $shop) {
        \App\Jobs\RefreshProductCacheJob::dispatch($shop->id);
    }
})
    ->dailyAt('03:00')
    ->name('refresh-product-catalog')
    ->withoutOverlapping();

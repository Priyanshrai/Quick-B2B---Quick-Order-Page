<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        if (config('app.env') !== 'local' || str_contains(config('app.url'), 'ngrok')) {
            URL::forceScheme('https');
        }

        // Use Bootstrap 5 pagination views
        Paginator::useBootstrapFive();
    }
}

<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Home page - No authentication required, shows install prompt or authenticated state
Route::get('/', function () {
    // If handle is provided, authenticate the shop
    if (request()->has('handle')) {
        $shop = \App\Models\Shop::where('handle', request('handle'))
            ->where('is_active', true)
            ->first();

        if ($shop) {
            return redirect()->route('dashboard', ['handle' => $shop->handle]);
        }
    }

    return view('welcome');
})->name('home');

// OAuth installation flow
Route::get('/install', [AuthController::class, 'install'])->name('auth.install');
Route::get('/auth/callback', [AuthController::class, 'callback'])->name('auth.callback');

// Protected routes requiring shop authentication
Route::middleware('auth.shopline')->group(function () {
    // Help
    Route::get('/help', function () {
        return view('help', ['shop' => request()->get('currentShop')]);
    })->middleware('billing.guard')->name('help');
    
    // Dashboard for authenticated shops (also supports optional ?handle= fallback)
    Route::get('/dashboard', function () {
        $shop = request()->get('currentShop');
        if (!$shop && request()->has('handle')) {
            $shop = \App\Models\Shop::where('handle', request('handle'))
                ->where('is_active', true)
                ->first();
        }

        return view('dashboard', ['shop' => $shop]);
    })->middleware('billing.guard')->name('dashboard');

    // Billing routes
    Route::get('/billing/manage', function () {
        $shop = request()->get('currentShop');
        $handle = $shop?->handle ?? request('handle');
        $packageKey = config('shopline.package_key');
        $url = "https://{$handle}.myshopline.com/admin/app-store/package/{$packageKey}";
        return redirect()->away($url);
    })->name('billing.manage');

    Route::get('/billing/required', function () {
        $shop = request()->get('currentShop');
        return view('billing.required', ['shop' => $shop]);
    })->name('billing.required');
});

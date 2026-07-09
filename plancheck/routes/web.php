<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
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
    // Helper function to get shop
    $getShop = function() {
        $shop = request()->get('currentShop');
        if (!$shop && request()->has('handle')) {
            $shop = \App\Models\Shop::where('handle', request('handle'))
                ->where('is_active', true)
                ->first();
        }
        return $shop;
    };
    
    // Dashboard (Home) - Main page with order cancellation records
    Route::get('/dashboard', function () use ($getShop) {
        return view('dashboard', ['shop' => $getShop()]);
    })->middleware('billing.guard')->name('dashboard');
    
    // Settings - Order cancellation configuration
    Route::get('/settings', function () use ($getShop) {
        return view('settings', ['shop' => $getShop()]);
    })->middleware('billing.guard')->name('settings');
    
    // Design - Customize cancellation form text
    Route::get('/design', function () use ($getShop) {
        return view('design', ['shop' => $getShop()]);
    })->middleware('billing.guard')->name('design');
    
    // FAQ - Help documentation
    Route::get('/faq', function () use ($getShop) {
        return view('faq', ['shop' => $getShop()]);
    })->middleware('billing.guard')->name('faq');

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

// Public — no auth middleware (shop may not be active yet during trial activation)
Route::get('/billing/sync', [BillingController::class, 'syncSubscription'])->name('billing.sync');

// Order cancellation API endpoints for dashboard frontend
use App\Http\Controllers\Api\OrderCancellationController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\ReasonController;
Route::get('/api/records', [OrderCancellationController::class, 'index']);
Route::get('/api/records/search', [OrderCancellationController::class, 'search']);
Route::post('/api/orders/{orderId}/cancel', [OrderCancellationController::class, 'cancel']);
Route::delete('/api/records/{orderId}', [OrderCancellationController::class, 'destroy']);

// Settings & Design
Route::get('/api/settings', [SettingsController::class, 'show']);
Route::post('/api/settings', [SettingsController::class, 'update']);
Route::post('/api/design', [SettingsController::class, 'updateDesign']);
// Script tag management
Route::post('/api/script-tag/enable', [SettingsController::class, 'enableScriptTag']);
Route::post('/api/script-tag/disable', [SettingsController::class, 'disableScriptTag']);

// Reasons CRUD
Route::get('/api/reasons', [ReasonController::class, 'index']);
Route::post('/api/reasons', [ReasonController::class, 'store']);
Route::post('/api/reasons/sort', [ReasonController::class, 'sort']);
Route::delete('/api/reasons/{id}', [ReasonController::class, 'destroy']);

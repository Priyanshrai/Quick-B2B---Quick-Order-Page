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

// ─── Public Pages (for App Store submission) ──────────────
Route::view('/privacy', 'privacy')->name('privacy');
Route::view('/faq', 'faq')->name('faq');

// Public — Partner API subscription sync (no auth needed)
Route::get('/billing/sync', [\App\Http\Controllers\BillingController::class, 'syncSubscription'])->name('billing.sync');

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

        // Auto-sync: try to find Quick Order page on store if not in DB
        if ($shop && !$shop->quick_order_page_id) {
            try {
                $api = new \App\Services\ShoplineApiService($shop);
                $page = $api->findQuickOrderPage();
                if ($page && !empty($page['id'])) {
                    $shop->update(['quick_order_page_id' => $page['id']]);
                    $shop->refresh();
                }
            } catch (\Throwable $e) {
                // Silently skip — page sync is non-critical
            }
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

    // ─── Page Management ─────────────────────────────────────
    Route::post('/page/create', [\App\Http\Controllers\PageController::class, 'createPage'])->middleware('billing.guard')->name('page.create');
    Route::post('/page/delete', [\App\Http\Controllers\PageController::class, 'deletePage'])->middleware('billing.guard')->name('page.delete');
    Route::post('/page/sync', [\App\Http\Controllers\PageController::class, 'syncPage'])->middleware('billing.guard')->name('page.sync');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\SettingsController::class, 'index'])->middleware('billing.guard')->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\SettingsController::class, 'save'])->middleware('billing.guard')->name('settings.save');
});

// ─── Quick Order Storefront (public, no auth needed) ─────────────
// Blocked if billing enabled & plan not active (prevent free-riding after trial)

Route::prefix('quick-order')->group(function () {

    // Quick Order page
    Route::get('/{handle}', function (string $handle) {
        $shop = \App\Models\Shop::where('handle', $handle)->first();

        // Store not found OR app uninstalled (is_active = false)
        if (!$shop || !$shop->is_active) {
            return response()->view('quick-order.inactive', [
                'reason' => 'unavailable',
            ], 200);
        }

        // Billing check — IMPORTANT: never redirect here.
        // This route is embedded inside the merchant's storefront iframe,
        // so a redirect renders as a blank/grey box on their store page.
        if (config('shopline.enable_billing') && config('shopline.subscription_required')) {
            $allowed = explode(',', (string) config('shopline.billing_allowed_statuses', 'active,grace'));
            $allowed = array_map('trim', $allowed);
            if (!in_array(strtolower((string) $shop->plan_status), $allowed, true)) {
                return response()->view('quick-order.inactive', [
                    'reason' => 'plan_inactive',
                    'shop'   => $shop,
                ], 200);
            }
        }

        return view('quick-order.proxy', [
            'shop'             => $shop,
            'storefrontToken'  => $shop->storefront_access_token,
            'settings'         => \App\Models\QuickOrderSetting::forShop($shop->id),
        ]);
    })->name('quick-order.page');

    // Products API
    Route::get('/{handle}/api/products', [\App\Http\Controllers\QuickOrderController::class, 'products']);
    Route::get('/{handle}/api/products/status', [\App\Http\Controllers\QuickOrderController::class, 'productsStatus']);
    Route::post('/{handle}/api/products/refresh', [\App\Http\Controllers\QuickOrderController::class, 'refreshProducts']);

    // Draft Order API
    Route::post('/{handle}/api/draft-order', [\App\Http\Controllers\QuickOrderController::class, 'draftOrder']);

    // Sample CSV download
    Route::get('/{handle}/sample-csv', function () {
        return response()->download(public_path('sample-order.csv'));
    })->name('quick-order.sample-csv');
});

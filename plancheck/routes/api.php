<?php

use App\Http\Controllers\WebhookController;
use App\Http\Middleware\VerifyShoplineWebhook;
use App\Http\Middleware\CorsForStorefront;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\OrderCancellationController;

use App\Http\Controllers\StorefrontController;

/*
|--------------------------------------------------------------------------
| API Routes - Webhooks
|--------------------------------------------------------------------------
|
| SHOPLINE webhook endpoints for receiving events from the platform
| All webhook routes are protected by HMAC signature verification
|
*/

// Webhook routes with signature verification middleware
Route::prefix('webhooks')->middleware(VerifyShoplineWebhook::class)->group(function () {
    // App lifecycle webhooks (handles both install and uninstall)
    Route::post('app/lifecycle', [WebhookController::class, 'handleLifecycle']);

    // GDPR webhooks (optional; will only be registered by WebhookService if enabled)
    Route::post('gdpr/customer_redact', [WebhookController::class, 'handleCustomerRedact'])
        ->name('webhook.gdpr.customer');
    Route::post('gdpr/shop_redact', [WebhookController::class, 'handleShopRedact'])
        ->name('webhook.gdpr.shop');

    // Orders and refunds
    Route::post('orders/cancelled', [WebhookController::class, 'handleOrderCancelled']);
    Route::post('refunds/create', [WebhookController::class, 'handleRefundCreated']);
});


// Storefront endpoints for order cancellation widget
Route::middleware(CorsForStorefront::class)->group(function () {
    Route::post('store/get/data', [StorefrontController::class, 'getData']);
    Route::post('store/order/cancel', [StorefrontController::class, 'submitCancel']);
});


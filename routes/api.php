<?php

use App\Http\Controllers\WebhookController;
use App\Http\Middleware\VerifyShoplineWebhook;
use Illuminate\Support\Facades\Route;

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
});

<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{

    /**
     * Handle app lifecycle webhook (apps/installed_uninstalled)
     * This single webhook handles BOTH install and uninstall events
     */
    public function handleLifecycle(Request $request)
    {
        $payload = $request->all();
        $operate = $payload['operate'] ?? null;
        $topic = $request->header('X-Shopline-Topic') ?? $payload['topic'] ?? null;

        Log::info('Received app lifecycle webhook', [
            'operate' => $operate,
            'topic' => $topic,
            'payload' => $payload,
            'headers' => $request->headers->all()
        ]);

        // Respond immediately with 200 OK (webhook best practice)
        response()->json(['status' => 'received'], 200)->send();

        try {
            // Determine if this is an install or uninstall event
            // SHOPLINE sends 'operate' field with 'INSTALL' or 'UNINSTALL'
            if ($operate === 'UNINSTALL' || str_contains($topic ?? '', 'uninstall')) {
                $this->processUninstall($payload);
            } elseif ($operate === 'INSTALL' || str_contains($topic ?? '', 'install')) {
                $this->processInstall($payload);
            } elseif ($topic && str_contains($topic, 'appsubscription/')) {
                // Billing subscription events (optional)
                if (class_exists(\App\Jobs\ProcessSubscriptionWebhook::class)) {
                    \App\Jobs\ProcessSubscriptionWebhook::dispatch($topic, $payload);
                }
            } else {
                Log::warning('Unknown lifecycle event', [
                    'operate' => $operate,
                    'topic' => $topic
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to process lifecycle webhook', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * GDPR customers/redact handler
     */
    public function handleCustomerRedact(Request $request)
    {
        $payload = $request->all();
        Log::info('GDPR customers/redact webhook received', [
            'payload' => $payload,
            'headers' => $request->headers->all()
        ]);

        // Respond immediately
        response()->json(['status' => 'received'], 200)->send();

        try {
            $shopHandle = $this->extractShopHandleFromPayload($payload);
            if (!$shopHandle) {
                Log::warning('GDPR customers/redact: could not resolve shop handle');
                return;
            }
            $shop = Shop::where('handle', $shopHandle)->first();
            if (!$shop) {
                Log::warning('GDPR customers/redact: shop not found', ['shop_handle' => $shopHandle]);
                return;
            }
            if (class_exists(\App\Jobs\GdprCustomerRedactJob::class)) {
                \App\Jobs\GdprCustomerRedactJob::dispatch($shop->id, $payload);
            }
        } catch (\Throwable $e) {
            Log::error('GDPR customers/redact failed', ['error' => $e->getMessage()]);
        }
    }

    /**
     * GDPR merchants/redact handler
     */
    public function handleShopRedact(Request $request)
    {
        $payload = $request->all();
        Log::info('GDPR merchants/redact webhook received', [
            'payload' => $payload,
            'headers' => $request->headers->all()
        ]);

        // Respond immediately
        response()->json(['status' => 'received'], 200)->send();

        try {
            $shopHandle = $this->extractShopHandleFromPayload($payload);
            if (!$shopHandle) {
                Log::warning('GDPR merchants/redact: could not resolve shop handle');
                return;
            }
            $shop = Shop::where('handle', $shopHandle)->first();
            if (!$shop) {
                Log::warning('GDPR merchants/redact: shop not found', ['shop_handle' => $shopHandle]);
                return;
            }
            if (class_exists(\App\Jobs\GdprShopRedactJob::class)) {
                \App\Jobs\GdprShopRedactJob::dispatch($shop->id);
            }
        } catch (\Throwable $e) {
            Log::error('GDPR merchants/redact failed', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Process app installation
     */
    protected function processInstall(array $payload)
    {
        Log::info('App installation webhook received', [
            'shop_handle' => $this->extractShopHandleFromPayload($payload)
        ]);
        // App installation is handled during OAuth flow in AuthController
        // No additional action needed here
    }

    /**
     * Process app uninstallation
     */
    protected function processUninstall(array $payload)
    {
        $shopHandle = $this->extractShopHandleFromPayload($payload);

        if (!$shopHandle) {
            Log::warning('Could not extract shop handle from uninstall webhook', [
                'payload' => $payload
            ]);
            return;
        }

        // Find shop
        $shop = Shop::where('handle', $shopHandle)->first();

        if (!$shop) {
            Log::warning('Shop not found for uninstall webhook', [
                'shop_handle' => $shopHandle
            ]);
            return;
        }

        Log::info('Processing app uninstall', [
            'shop_id' => $shop->id,
            'shop_handle' => $shop->handle
        ]);

        // Mark shop as inactive
        $shop->update(['is_active' => false]);

        // Try to delete Quick Order page NOW (token may still be valid)
        $this->deletePageIfExists($shop);

        Log::info('Shop deactivated due to uninstall webhook', [
            'shop_id' => $shop->id,
            'shop_handle' => $shop->handle
        ]);

        // Dispatch cleanup job (cache files, best-effort page delete if sync failed)
        \App\Jobs\CleanupUninstalledStoreJob::dispatch($shop->id)
            ->delay(now()->addSeconds(5));

        Log::info('Cleanup job dispatched for uninstalled shop', [
            'shop_id' => $shop->id
        ]);
    }

    /**
     * Try to delete Quick Order page synchronously (before token is revoked).
     */
    private function deletePageIfExists(\App\Models\Shop $shop): void
    {
        try {
            $api = new \App\Services\ShoplineApiService($shop);
            $page = $api->findQuickOrderPage();
            if ($page && !empty($page['id'])) {
                $api->deletePage($page['id']);
                $shop->update(['quick_order_page_id' => null]);
                Log::info('Uninstall: Quick Order page deleted (sync)', [
                    'shop_handle' => $shop->handle,
                    'page_id'     => $page['id'],
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Uninstall: Could not delete page synchronously (token may be revoked)', [
                'shop_handle' => $shop->handle,
                'error'       => $e->getMessage(),
            ]);
        }
    }

    /**
     * Extract shop handle from webhook payload array
     */
    protected function extractShopHandleFromPayload(array $payload): ?string
    {
        // SHOPLINE sends the handle directly in the payload - use this first
        if (isset($payload['handle'])) {
            return $payload['handle'];
        }

        if (isset($payload['shop']['handle'])) {
            return $payload['shop']['handle'];
        }

        // Fallback: Try to find by shop_id if provided
        if (isset($payload['shop_id'])) {
            $shop = Shop::find($payload['shop_id']);
            return $shop?->handle;
        }

        // Note: merchant_id is sent by SHOPLINE but not stored in shops table
        // If you add merchant_id column later, you can uncomment:
        // if (isset($payload['merchant_id'])) {
        //     $shop = Shop::where('merchant_id', $payload['merchant_id'])->first();
        //     return $shop?->handle;
        // }

        return null;
    }

}

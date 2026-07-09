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
     * Order cancelled webhook: update local record
     */
    public function handleOrderCancelled(Request $request)
    {
        $payload = $request->all();
        Log::info('Order cancelled webhook received', ['payload' => $payload]);
        response()->json(['status' => 'received'], 200)->send();
        try {
            $orderId = $payload['id'] ?? $payload['order_id'] ?? null;
            if (!$orderId) return;
            $existing = \App\Models\OrderCancellation::where('order_id', (string)$orderId)->first();
            $data = [
                'order_name' => $payload['name'] ?? (string)$orderId,
                'date' => $payload['cancelled_at'] ?? now(),
                'customer_email' => $payload['email'] ?? null,
                'products' => $payload['line_items'] ?? [],
                'refund_status' => $payload['financial_status'] ?? 'pending',
                'order_status' => 'canceled',
            ];
            // Only set price/reason when creating a new record; never overwrite existing values
            if (!$existing) {
                $data['price'] = $payload['total_price'] ?? null;
                $incomingReason = $payload['cancel_reason'] ?? '';
                $data['reason'] = ($incomingReason && strtolower($incomingReason) !== 'customer') ? $incomingReason : '';
            }
            \App\Models\OrderCancellation::updateOrCreate(
                ['order_id' => (string)$orderId],
                $data
            );
        } catch (\Throwable $e) {
            Log::error('handleOrderCancelled failed', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Refund created webhook: update refund status
     */
    public function handleRefundCreated(Request $request)
    {
        $payload = $request->all();
        Log::info('Refund created webhook received', ['payload' => $payload]);
        response()->json(['status' => 'received'], 200)->send();
        try {
            $orderId = $payload['order_id'] ?? null;
            if (!$orderId) return;
            // Derive refunded amount from transactions_v2 or order_adjustments
            $amount = 0.0;
            if (!empty($payload['transactions_v2']) && is_array($payload['transactions_v2'])) {
                foreach ($payload['transactions_v2'] as $tx) {
                    $amt = isset($tx['amount']) ? (float)$tx['amount'] : 0.0;
                    if (strtolower($tx['kind'] ?? '') === 'refund') {
                        $amount += $amt;
                    }
                }
            } elseif (!empty($payload['order_adjustments']) && is_array($payload['order_adjustments'])) {
                foreach ($payload['order_adjustments'] as $adj) {
                    $amt = isset($adj['amount']) ? (float)$adj['amount'] : 0.0;
                    $amount += abs($amt);
                }
            }
            // Decide full vs partial based on existing stored total price (if available)
            $existing = \App\Models\OrderCancellation::where('order_id', (string)$orderId)->first();
            $refundStatus = 'full';
            if ($existing && is_numeric($existing->price)) {
                $total = (float)$existing->price;
                if ($total > 0 && abs($amount - $total) > 0.01) {
                    $refundStatus = 'partial';
                }
            }
            $update = ['refund_status' => $refundStatus];
            if ($amount > 0) { $update['price'] = number_format($amount, 2, '.', ''); }
            \App\Models\OrderCancellation::where('order_id', (string)$orderId)
                ->update($update);
        } catch (\Throwable $e) {
            Log::error('handleRefundCreated failed', ['error' => $e->getMessage()]);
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

        Log::info('Shop deactivated due to uninstall webhook', [
            'shop_id' => $shop->id,
            'shop_handle' => $shop->handle
        ]);

        // Dispatch cleanup job
        \App\Jobs\CleanupUninstalledStoreJob::dispatch($shop->id)
            ->delay(now()->addSeconds(5));

        Log::info('Cleanup job dispatched for uninstalled shop', [
            'shop_id' => $shop->id
        ]);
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

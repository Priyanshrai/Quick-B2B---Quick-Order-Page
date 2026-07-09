<?php

namespace App\Jobs;

use App\Models\Shop;
use App\Services\ShoplineApiService;
use App\Services\WebhookService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SetupShopWebhooksJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public int $tries = 3;
    public int $timeout = 120; // 2 minutes
    public int $shopId;
    public ?array $webhooksToProcess;
    public string $mode;

    /**
     * Create a new job instance.
     */
    public function __construct(int $shopId, ?array $webhooks = null, string $mode = 'setup')
    {
        $this->shopId = $shopId;
        $this->webhooksToProcess = $webhooks;
        $this->mode = $mode;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $shop = Shop::find($this->shopId);

        if (!$shop) {
            Log::error('Shop not found for webhook operation', [
                'shop_id' => $this->shopId,
                'mode' => $this->mode
            ]);
            return;
        }

        if (!$shop->is_active) {
            Log::warning('Attempted webhook operation for inactive shop', [
                'shop_id' => $this->shopId,
                'shop_handle' => $shop->handle,
                'mode' => $this->mode
            ]);
            return;
        }

        if ($shop->isTokenExpired()) {
            Log::warning('Access token expired for webhook operation', [
                'shop_id' => $this->shopId,
                'shop_handle' => $shop->handle,
                'mode' => $this->mode
            ]);
            return;
        }

        // Get webhooks to process
        // Default to all webhooks if not specified
        $webhooks = $this->webhooksToProcess ?? WebhookService::getWebhooks();

        Log::info("Webhook {$this->mode} job started", [
            'shop_id' => $this->shopId,
            'shop_handle' => $shop->handle,
            'mode' => $this->mode,
            'webhooks_count' => count($webhooks)
        ]);

        if ($this->mode === 'remove') {
            $this->removeWebhooks($shop, $webhooks);
        } else {
            $this->setupWebhooks($shop, $webhooks);
        }
    }

    /**
     * Setup webhooks for the shop
     */
    protected function setupWebhooks(Shop $shop, array $webhooks): void
    {
        $apiService = new ShoplineApiService($shop);

        $created = 0;
        $existing = 0;
        $failed = 0;

        foreach ($webhooks as $topic => $address) {
            try {
                // Check if webhook already exists
                $existingWebhook = $apiService->findWebhook($topic, $address);

                if ($existingWebhook) {
                    Log::info('Webhook already exists, skipping', [
                        'shop_handle' => $shop->handle,
                        'topic' => $topic,
                        'webhook_id' => $existingWebhook['id']
                    ]);
                    $existing++;
                    continue;
                }

                // Create new webhook
                $response = $apiService->createWebhook($topic, $address);

                if (isset($response['webhook']['id'])) {
                    Log::info('Webhook created successfully', [
                        'shop_handle' => $shop->handle,
                        'topic' => $topic,
                        'webhook_id' => $response['webhook']['id']
                    ]);
                    $created++;
                } else {
                    Log::warning('Webhook created but no ID returned', [
                        'shop_handle' => $shop->handle,
                        'topic' => $topic
                    ]);
                    $created++;
                }

            } catch (\Exception $e) {
                Log::error('Failed to setup webhook', [
                    'shop_handle' => $shop->handle,
                    'topic' => $topic,
                    'address' => $address,
                    'error' => $e->getMessage()
                ]);
                $failed++;
            }
        }

        Log::info('Webhook setup job completed', [
            'shop_id' => $shop->id,
            'shop_handle' => $shop->handle,
            'created' => $created,
            'existing' => $existing,
            'failed' => $failed,
            'total' => count($webhooks)
        ]);
    }

    /**
     * Remove webhooks from the shop
     */
    protected function removeWebhooks(Shop $shop, array $webhooks): void
    {
        $apiService = new ShoplineApiService($shop);

        $removed = 0;
        $notFound = 0;
        $failed = 0;

        foreach ($webhooks as $topic => $address) {
            try {
                // Find the webhook to remove
                $webhook = $apiService->findWebhook($topic, $address);

                if (!$webhook) {
                    Log::info('Webhook not found, already removed or never existed', [
                        'shop_handle' => $shop->handle,
                        'topic' => $topic
                    ]);
                    $notFound++;
                    continue;
                }

                // Delete the webhook
                $apiService->deleteWebhook($webhook['id']);

                Log::info('Webhook removed successfully', [
                    'shop_handle' => $shop->handle,
                    'topic' => $topic,
                    'webhook_id' => $webhook['id']
                ]);
                $removed++;

            } catch (\Exception $e) {
                // Non-blocking: log error and continue
                Log::warning('Failed to remove webhook (non-blocking)', [
                    'shop_handle' => $shop->handle,
                    'topic' => $topic,
                    'error' => $e->getMessage()
                ]);
                $failed++;
            }
        }

        Log::info('Webhook removal job completed', [
            'shop_id' => $shop->id,
            'shop_handle' => $shop->handle,
            'removed' => $removed,
            'not_found' => $notFound,
            'failed' => $failed,
            'total' => count($webhooks)
        ]);
    }

    /**
     * Handle job failure
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Webhook setup job failed permanently', [
            'shop_id' => $this->shopId,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}

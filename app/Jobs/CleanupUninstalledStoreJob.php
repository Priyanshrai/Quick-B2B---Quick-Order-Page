<?php

namespace App\Jobs;

use App\Models\Shop;
use App\Services\ShoplineApiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CleanupUninstalledStoreJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 60;

    protected int $shopId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $shopId)
    {
        $this->shopId = $shopId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $shop = Shop::find($this->shopId);

        if (!$shop) {
            Log::warning('Shop not found for cleanup', ['shop_id' => $this->shopId]);
            return;
        }

        Log::info('Starting uninstall cleanup', [
            'shop_id' => $shop->id,
            'shop_handle' => $shop->handle
        ]);

        // Delete Quick Order page from store
        try {
            $api = new ShoplineApiService($shop);
            $page = $api->findQuickOrderPage();

            if ($page && !empty($page['id'])) {
                $api->deletePage($page['id']);
                Log::info('Uninstall: Quick Order page deleted', [
                    'shop_handle' => $shop->handle,
                    'page_id'     => $page['id'],
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Uninstall: Failed to delete Quick Order page', [
                'shop_handle' => $shop->handle,
                'error'       => $e->getMessage(),
            ]);
        }

        // Clean up cached files
        try {
            \Illuminate\Support\Facades\Storage::deleteDirectory("quickb2b/{$shop->handle}");
        } catch (\Throwable $e) {
            Log::warning('Uninstall: Failed to delete cache', ['error' => $e->getMessage()]);
        }

        // Deactivate shop
        $shop->update(['is_active' => false]);

        Log::info('Uninstall cleanup completed', [
            'shop_id' => $shop->id,
            'shop_handle' => $shop->handle
        ]);
    }

    /**
     * Handle job failure
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('CleanupUninstalledStoreJob failed', [
            'shop_id' => $this->shopId,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}

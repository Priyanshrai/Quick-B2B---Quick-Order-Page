<?php

namespace App\Jobs;

use App\Models\Shop;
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

        // Add your custom cleanup logic here
        // For example: delete related data, notify external services, etc.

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

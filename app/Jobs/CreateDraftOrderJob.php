<?php

namespace App\Jobs;

use App\Models\Shop;
use App\Services\ShoplineApiService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CreateDraftOrderJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300;
    public int $shopId;
    public array $lineItems;
    public ?string $email;

    public function __construct(int $shopId, array $lineItems, ?string $email = null)
    {
        $this->shopId    = $shopId;
        $this->lineItems = $lineItems;
        $this->email     = $email;
    }

    public function handle(): void
    {
        $shop = Shop::find($this->shopId);

        if (!$shop || !$shop->is_active) {
            Log::warning('CreateDraftOrderJob: Shop not found', ['shop_id' => $this->shopId]);
            return;
        }

        try {
            $api = new ShoplineApiService($shop);

            // Split into batches of 100 if needed
            $chunks = array_chunk($this->lineItems, 100);
            $created = [];

            foreach ($chunks as $i => $chunk) {
                $note = 'QuickB2B Order';
                if (count($chunks) > 1) {
                    $note .= ' (Part ' . ($i + 1) . ' of ' . count($chunks) . ')';
                }

                $result = $api->createDraftOrder($chunk, $this->email, $note);
                $created[] = $result['draft_order']['id'] ?? null;

                // Small delay between batches to avoid rate limiting
                if ($i < count($chunks) - 1) {
                    sleep(2);
                }
            }

            Log::info('CreateDraftOrderJob: Complete', [
                'shop_handle' => $shop->handle,
                'orders'      => count($created),
            ]);

        } catch (\Throwable $e) {
            Log::error('CreateDraftOrderJob: Failed', [
                'shop_handle' => $shop->handle,
                'error'       => $e->getMessage(),
            ]);

            if ($this->attempts() < $this->tries) {
                throw $e; // Retry
            }
        }
    }
}

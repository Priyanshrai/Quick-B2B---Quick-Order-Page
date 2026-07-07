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

            // SHOPLINE draft order limit: max 100 line items per order. Chunk accordingly.
            $chunkSize = 100;
            $chunks = array_chunk($this->lineItems, $chunkSize);
            $totalChunks = count($chunks);
            $draftOrderIds = [];

            foreach ($chunks as $i => $chunk) {
                $note = 'QuickB2B Order';
                if ($totalChunks > 1) {
                    $note .= ' (Part ' . ($i + 1) . ' of ' . $totalChunks . ')';
                }

                $result = $api->createDraftOrder($chunk, note: $note);
                $draftOrderIds[] = $result['draft_order']['id'] ?? null;

                // Rate limit: max 4 req/sec → 250ms between calls
                if ($i < $totalChunks - 1) {
                    usleep(300000); // 300ms
                }
            }

            // Send ONE invoice for the first draft order, with info about the split
            if ($this->email && !empty($draftOrderIds[0])) {
                $msg = $totalChunks > 1
                    ? "QuickB2B Order (Part 1 of {$totalChunks} — {$totalChunks} draft orders created for your large order. View all in your account.)"
                    : 'QuickB2B Order';
                $api->sendDraftOrderInvoice($draftOrderIds[0], $this->email, customMessage: $msg);
            }

            Log::info('CreateDraftOrderJob: Complete', [
                'shop_handle' => $shop->handle,
                'chunks'      => $totalChunks,
                'items'       => count($this->lineItems),
                'order_ids'   => $draftOrderIds,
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

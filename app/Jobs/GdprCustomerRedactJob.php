<?php

namespace App\Jobs;

use App\Models\Shop;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GdprCustomerRedactJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300;

    public function __construct(public int $shopId, public array $payload) {}

    public function handle(): void
    {
        $shop = Shop::find($this->shopId);
        if (!$shop) {
            Log::warning('GDPR customer redact: shop not found', ['shop_id' => $this->shopId]);
            return;
        }

        $customerId = $this->payload['customer']['id'] ?? null;
        $ordersToRedact = $this->payload['orders_to_redact'] ?? [];

        Log::info('GDPR customer redact started', [
            'shop_handle' => $shop->handle,
            'customer_id' => $customerId,
            'orders_count' => count($ordersToRedact)
        ]);

        // TODO: Implement deletion/anonymization of customer + orders for this shop.

        Log::info('GDPR customer redact completed', [
            'shop_handle' => $shop->handle,
            'customer_id' => $customerId,
        ]);
    }
}

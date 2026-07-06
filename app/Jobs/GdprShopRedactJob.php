<?php

namespace App\Jobs;

use App\Models\Shop;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GdprShopRedactJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 600;

    public function __construct(public int $shopId) {}

    public function handle(): void
    {
        $shop = Shop::find($this->shopId);
        if (!$shop) {
            Log::warning('GDPR shop redact: shop not found', ['shop_id' => $this->shopId]);
            return;
        }

        Log::info('GDPR shop redact: deleting shop and associated data', [
            'shop_handle' => $shop->handle
        ]);

        // Depending on your schema, cascade deletes may remove associated data.
        $shop->delete();

        Log::info('GDPR shop redact: completed', [
            'shop_id' => $this->shopId
        ]);
    }
}

<?php

namespace App\Jobs;

use App\Models\Shop;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessSubscriptionWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $topic,
        public array $payload
    ) {}

    public function handle(): void
    {
        Log::info("Processing Subscription Webhook: {$this->topic}", $this->payload);

        $handle = $this->payload['handle'] ?? ($this->payload['shop']['handle'] ?? null);
        if (!$handle) {
            Log::error("Subscription webhook: missing handle");
            return;
        }

        $shop = Shop::where('handle', $handle)->first();
        if (!$shop) {
            Log::error("Subscription webhook: shop {$handle} not found");
            return;
        }

        switch ($this->topic) {
            case 'appsubscription/create':
                $this->activate($shop);
                break;
            case 'appsubscription/expiration':
                $this->expire($shop);
                break;
            case 'appsubscription/paid':
                Log::info("Subscription paid for {$handle}");
                break;
        }
    }

    /**
     * Per Partner API & Webhook Reference doc:
     * appsubscription/create webhook fields: subId, handle, appkey, subTime.
     * Fires for BOTH paid and trial subscriptions.
     *
     * The plan_name is resolved from the Partner API response (spu_key field)
     * or falls back to the configured SPU_KEY from config.
     */
    protected function activate(Shop $shop): void
    {
        // Per SHOPLINE webhook reference, the plan identifier ships INSIDE the
        // subPackage object as camelCase `spuKey` (not a top-level `spu_key`).
        $planName = $this->payload['subPackage']['spuKey']
            ?? $this->payload['spu_key']
            ?? $this->payload['plan_name']
            ?? config('shopline.spu_key')
            ?? 'Pro';

        // end_at may come as a 13-digit millisecond timestamp
        $endAt = null;
        if (isset($this->payload['end_at'])) {
            $endAt = \Carbon\Carbon::createFromTimestampMs((int) $this->payload['end_at']);
        } elseif (isset($this->payload['subPackage']['endAt'])) {
            $endAt = \Carbon\Carbon::createFromTimestampMs((int) $this->payload['subPackage']['endAt']);
        }

        $shop->forceFill([
            'plan_status'  => 'active',
            'plan_name'    => $planName,
            'plan_ends_at' => $endAt,
        ])->save();

        Log::info("Shop {$shop->handle} plan ACTIVATED via webhook", [
            'plan_name'    => $planName,
            'plan_ends_at' => $endAt,
        ]);
    }

    protected function expire(Shop $shop): void
    {
        $type = $this->payload['expirationType'] ?? -1;
        // 1 or 4 keep active (upgrade/renew), 3 grace period
        if (in_array($type, [1,4])) {
            Log::info("Expiration type {$type}: keeping active");
            return;
        }
        if ($type === 3) {
            $shop->forceFill(['plan_status' => 'grace'])->save();
            Log::warning("Shop {$shop->handle} in GRACE period");
            return;
        }
        $shop->forceFill(['plan_status' => 'cancelled'])->save();
        Log::warning("Shop {$shop->handle} plan CANCELLED");
    }
}

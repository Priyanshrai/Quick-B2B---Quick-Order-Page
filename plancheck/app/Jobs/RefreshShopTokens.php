<?php

namespace App\Jobs;

use App\Models\Shop;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class RefreshShopTokens implements ShouldQueue
{
    use Queueable;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Starting scheduled token refresh for all shops');

        // Get all active shops with tokens expiring within 2 hours
        $shops = Shop::where('is_active', true)
            ->where('token_expires_at', '<=', now()->addHours(2))
            ->get();

        if ($shops->isEmpty()) {
            Log::info('No shops require token refresh at this time');
            return;
        }

        $successCount = 0;
        $failureCount = 0;

        foreach ($shops as $shop) {
            try {
                Log::info('Refreshing token for shop', [
                    'handle' => $shop->handle,
                    'expires_at' => $shop->token_expires_at
                ]);

                $shop->refreshAccessToken();
                $successCount++;

                Log::info('Successfully refreshed token', [
                    'handle' => $shop->handle,
                    'new_expiry' => $shop->token_expires_at
                ]);
            } catch (\Exception $e) {
                $failureCount++;

                Log::error('Failed to refresh token for shop', [
                    'handle' => $shop->handle,
                    'error' => $e->getMessage()
                ]);

                // Optionally notify admin or disable shop
                // You could send a notification here
            }
        }

        Log::info('Completed scheduled token refresh', [
            'total_shops' => $shops->count(),
            'successful' => $successCount,
            'failed' => $failureCount
        ]);
    }
}

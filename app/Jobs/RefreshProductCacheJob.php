<?php

namespace App\Jobs;

use App\Models\Shop;
use App\Services\ShoplineApiService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class RefreshProductCacheJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public int $tries = 1;
    public int $timeout = 600; // 10 minutes for large catalogs
    public int $shopId;

    public function __construct(int $shopId)
    {
        $this->shopId = $shopId;
    }

    public function handle(): void
    {
        $shop = Shop::find($this->shopId);

        if (!$shop || !$shop->is_active) {
            Log::warning('RefreshProductCache: Shop not found or inactive', [
                'shop_id' => $this->shopId,
            ]);
            return;
        }

        $dir = "quickb2b/{$shop->handle}";
        Storage::makeDirectory($dir);

        $this->setProgress($shop->handle, 'starting', 0);

        try {
            $api = new ShoplineApiService($shop);

            // Step 1: Create bulk query task
            $this->setProgress($shop->handle, 'querying', 10);

            $bulkTask = $api->createBulkProductQuery();

            if (empty($bulkTask['id'])) {
                $this->setProgress($shop->handle, 'failed', 0, 'Could not start bulk operation');
                return;
            }

            // Step 2: Poll until complete (max 5 minutes)
            $url = null;
            for ($i = 0; $i < 60; $i++) {
                $status = $api->getCurrentBulkOperation();
                $taskStatus = $status['status'] ?? '';

                if ($taskStatus === 'COMPLETED') {
                    $url = $status['url'] ?? null;
                    break;
                }

                if (in_array($taskStatus, ['FAILED', 'EXPIRED', 'CANCELED'])) {
                    $this->setProgress($shop->handle, 'failed', 0, "Bulk task {$taskStatus}: " . ($status['errorCode'] ?? ''));
                    return;
                }

                // Update progress every 3 polls
                if ($i % 3 === 0) {
                    $count = $status['completedCount'] ?? 0;
                    $this->setProgress($shop->handle, 'processing', min(20 + ($i * 2), 80), null, (int) $count);
                }

                sleep(5);
            }

            if (!$url) {
                $this->setProgress($shop->handle, 'failed', 0, 'Bulk operation timed out');
                return;
            }

            // Step 3: Download JSONL
            $this->setProgress($shop->handle, 'downloading', 85);

            $ctx = stream_context_create(['http' => ['timeout' => 120]]);
            $jsonl = @file_get_contents($url, false, $ctx);

            if ($jsonl === false) {
                $this->setProgress($shop->handle, 'failed', 0, 'Could not download bulk data');
                return;
            }

            // Step 4: Parse JSONL → cache format
            $this->setProgress($shop->handle, 'parsing', 90);

            $products = $this->parseBulkJsonl($jsonl);

            // Step 5: Save to storage
            Storage::put("{$dir}/products.json", json_encode($products));

            $this->setProgress($shop->handle, 'complete', 100, null, count($products));

            Log::info('RefreshProductCache: Complete', [
                'shop_handle' => $shop->handle,
                'product_count' => count($products),
            ]);

        } catch (\Throwable $e) {
            Log::error('RefreshProductCache: Failed', [
                'shop_handle' => $shop->handle,
                'error' => $e->getMessage(),
            ]);
            $this->setProgress($shop->handle, 'failed', 0, $e->getMessage());
        }
    }

    /**
     * Parse SHOPLINE bulk JSONL into QuickB2B cache format.
     * One line = one product. Variants are nested inside each product.
     *
     * Output format per variant:
     * {
     *   id, title, tags, vendor, image_url,
     *   variant_id, variant_title, sku, price,
     *   inventory, inventory_tracked,
     *   collections: [...]
     * }
     */
    private function parseBulkJsonl(string $jsonl): array
    {
        $products = [];

        foreach (explode("\n", $jsonl) as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            $product = json_decode($line, true);
            if (!$product || empty($product['variants'])) continue;

            $productId    = $product['id'] ?? '';
            $productTitle = $product['title'] ?? '';
            $tags         = $product['tags'] ?? '';
            $vendor       = $product['vendor'] ?? '';

            // Featured media (new) or image (deprecated)
            $imageUrl = $product['featured_media']['src'] ?? $product['image']['src'] ?? '';

            // Collections (if available from bulk operation)
            $collections = [];
            if (!empty($product['collections'])) {
                foreach ($product['collections'] as $col) {
                    if (!empty($col['title'])) {
                        $collections[] = $col['title'];
                    }
                }
            }

            foreach ($product['variants'] as $variant) {
                $inventoryPolicy = $variant['inventory_policy'] ?? 'deny';
                $inventoryTracked = ($inventoryPolicy === 'deny');

                $products[] = [
                    'id'                => $productId,
                    'title'             => $productTitle,
                    'tags'              => $tags,
                    'vendor'            => $vendor,
                    'image_url'         => $imageUrl,
                    'variant_id'        => $variant['id'] ?? '',
                    'variant_title'     => $variant['title'] ?? 'Default',
                    'sku'               => $variant['sku'] ?? '',
                    'price'             => $variant['price'] ?? '0',
                    'inventory'         => (int) ($variant['inventory_quantity'] ?? 0),
                    'inventory_tracked' => $inventoryTracked,
                    'collections'       => $collections,
                ];
            }
        }

        return $products;
    }

    /**
     * Save progress to a JSON file for frontend polling.
     */
    private function setProgress(string $handle, string $status, int $percent, ?string $error = null, ?int $records = null): void
    {
        $data = [
            'status'    => $status,
            'percent'   => $percent,
            'updatedAt' => now()->toIso8601String(),
        ];

        if ($error)   $data['error'] = $error;
        if ($records) $data['records'] = $records;

        Storage::put("quickb2b/{$handle}/catalog_progress.json", json_encode($data));
    }
}

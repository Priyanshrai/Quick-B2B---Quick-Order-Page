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
    public int $timeout = 600;
    public int $shopId;

    public function __construct(int $shopId)
    {
        $this->shopId = $shopId;
    }

    public function handle(): void
    {
        $shop = Shop::find($this->shopId);

        if (!$shop || !$shop->is_active) {
            Log::warning('RefreshProductCache: Shop not found or inactive', ['shop_id' => $this->shopId]);
            return;
        }

        $dir = "quickb2b/{$shop->handle}";
        Storage::makeDirectory($dir);
        $this->setProgress($shop->handle, 'starting', 0);

        try {
            $api = new ShoplineApiService($shop);

            $this->setProgress($shop->handle, 'querying', 10);
            $bulkTask = $api->createBulkProductQuery();

            if (empty($bulkTask['id'])) {
                $this->setProgress($shop->handle, 'failed', 0, 'Could not start bulk operation');
                return;
            }

            $url = null;
            for ($i = 0; $i < 60; $i++) {
                $status = $api->getCurrentBulkOperation();
                $taskStatus = $status['status'] ?? '';
                if ($taskStatus === 'COMPLETED') { $url = $status['url'] ?? null; break; }
                if (in_array($taskStatus, ['FAILED', 'EXPIRED', 'CANCELED'])) {
                    $this->setProgress($shop->handle, 'failed', 0, "Bulk {$taskStatus}");
                    return;
                }
                if ($i % 3 === 0) {
                    $this->setProgress($shop->handle, 'processing', min(20 + ($i * 2), 80), null, (int)($status['completedCount'] ?? 0));
                }
                sleep(5);
            }

            if (!$url) { $this->setProgress($shop->handle, 'failed', 0, 'Timed out'); return; }

            $this->setProgress($shop->handle, 'downloading', 85);
            $ctx = stream_context_create(['http' => ['timeout' => 120]]);
            $jsonl = @file_get_contents($url, false, $ctx);
            if ($jsonl === false) { $this->setProgress($shop->handle, 'failed', 0, 'Download failed'); return; }

            $this->setProgress($shop->handle, 'parsing', 90);
            $products = $this->parseBulkResponse($jsonl);

            Storage::put("{$dir}/products.json", json_encode($products));
            $this->setProgress($shop->handle, 'complete', 100, null, count($products));

            Log::info('RefreshProductCache: Complete', [
                'shop_handle' => $shop->handle,
                'product_count' => count($products),
            ]);

        } catch (\Throwable $e) {
            Log::error('RefreshProductCache: Failed', ['shop_handle' => $shop->handle, 'error' => $e->getMessage()]);
            $this->setProgress($shop->handle, 'failed', 0, $e->getMessage());
        }
    }

    private function parseBulkResponse(string $jsonl): array
    {
        // SHOPLINE bulk operations return JSONL (JSON Lines) — each line is a standalone JSON
        $rawProducts = [];
        $lines = explode("\n", trim($jsonl));
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            $data = json_decode($line, true);
            if (!$data) {
                Log::warning('RefreshProductCache: Skipped invalid JSON line', ['line_preview' => substr($line, 0, 100)]);
                continue;
            }
            // Each JSONL line is {"products": [...]}
            if (isset($data['products'])) {
                $rawProducts = array_merge($rawProducts, $data['products']);
            }
        }

        Log::info('RefreshProductCache: Parsed JSONL', [
            'total_lines'   => count($lines),
            'total_products'=> count($rawProducts),
        ]);

        $result = [];

        foreach ($rawProducts as $product) {
            $pid = $product['id'] ?? '';
            // SHOPLINE bulk uses 'image' not 'featured_media'
            $imageUrl = $product['featured_media']['src'] ?? $product['image']['src'] ?? '';

            foreach ($product['variants'] ?? [] as $variant) {
                // inventory_tracker (boolean) tells if SHOPLINE tracks inventory for this variant
                // inventory_policy ("deny"/"continue") is about overselling — NOT about tracking
                $tracked = $variant['inventory_tracker'] ?? true;
                $result[] = [
                    'id' => $pid, 'handle' => $product['handle'] ?? '', 'title' => $product['title'] ?? '',
                    'tags' => $product['tags'] ?? '', 'vendor' => $product['vendor'] ?? '',
                    'image_url' => $imageUrl, 'published_scope' => $product['published_scope'] ?? 'web',
                    'status' => $product['status'] ?? 'active',
                    'variant_id' => $variant['id'] ?? '', 'variant_title' => $variant['title'] ?? 'Default',
                    'sku' => $variant['sku'] ?? '', 'price' => $variant['price'] ?? '0',
                    'inventory' => (int)($variant['inventory_quantity'] ?? 0),
                    'inventory_tracked' => $tracked, 'collections' => [],
                ];
            }
        }

        return $result;
    }

    private function setProgress(string $handle, string $status, int $percent, ?string $error = null, ?int $records = null): void
    {
        Storage::put("quickb2b/{$handle}/catalog_progress.json", json_encode([
            'status' => $status, 'percent' => $percent,
            'updatedAt' => now()->toIso8601String(),
            'error' => $error, 'records' => $records,
        ]));
    }
}

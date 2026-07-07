<?php

namespace App\Http\Controllers;

use App\Jobs\CreateDraftOrderJob;
use App\Jobs\RefreshProductCacheJob;
use App\Models\Shop;
use App\Services\ShoplineApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class QuickOrderController extends Controller
{
    /**
     * GET /quick-order/{handle}/api/products
     * Return cached products with server-side search, filter, and pagination.
     */
    public function products(Request $request, string $handle)
    {
        $shop = Shop::where('handle', $handle)->where('is_active', true)->first();

        if (!$shop) {
            return response()->json(['error' => 'Shop not found'], 404);
        }

        $filePath = "quickb2b/{$shop->handle}/products.json";

        // If no cache exists, trigger a refresh and return empty
        if (!Storage::exists($filePath)) {
            RefreshProductCacheJob::dispatch($shop->id);

            return response()->json([
                'products'  => [],
                'total'     => 0,
                'page'      => 1,
                'totalPages'=> 0,
                'hasMore'   => false,
                'source'    => 'waiting',
            ]);
        }

        $allProducts = json_decode(Storage::get($filePath), true) ?: [];

        // Only show active products on Online Store channel
        $allProducts = array_values(array_filter($allProducts, function ($p) {
            $scope = $p['published_scope'] ?? '';
            $status = $p['status'] ?? 'active';
            return (empty($scope) || str_contains($scope, 'web'))
                && $status === 'active';
        }));

        // Apply shop settings filters
        $settings = \App\Models\QuickOrderSetting::forShop($shop->id);
        $allProducts = $this->applySettingsFilters($allProducts, $settings);

        // Server-side search with filter type
        $q      = trim($request->query('q', ''));
        $filter = $request->query('filter', 'all');
        $allProducts = $this->filterProductsBySearch($allProducts, $q, $filter);

        $total = count($allProducts);

        // Pagination — per_page=0 means "all" (used by Select All Pages)
        $perPageRaw = (int) $request->query('per_page', 50);
        if ($perPageRaw === 0) {
            $perPage = max($total, 1); // return all products
        } else {
            $perPage = min(500, max(10, $perPageRaw));
        }
        $page    = max(1, (int) $request->query('page', 1));
        $offset  = ($page - 1) * $perPage;
        $totalPages = (int) ceil($total / $perPage);
        $products   = array_slice($allProducts, $offset, $perPage);

        return response()->json([
            'products'   => $products,
            'total'      => $total,
            'page'       => $page,
            'perPage'    => $perPage,
            'totalPages' => $totalPages,
            'hasMore'    => $offset + $perPage < $total,
            'source'     => 'cache',
        ]);
    }

    /**
     * GET /quick-order/{handle}/api/products/status
     * Returns the catalog refresh progress.
     */
    public function productsStatus(Request $request, string $handle)
    {
        $shop = Shop::where('handle', $handle)->where('is_active', true)->first();

        if (!$shop) {
            return response()->json(['status' => 'error', 'message' => 'Shop not found'], 404);
        }

        $progressPath = "quickb2b/{$shop->handle}/catalog_progress.json";

        if (!Storage::exists($progressPath)) {
            return response()->json(['status' => 'idle']);
        }

        return response()->json(
            json_decode(Storage::get($progressPath), true) ?: ['status' => 'idle']
        );
    }

    /**
     * POST /quick-order/{handle}/api/products/refresh
     * Manually trigger a product catalog refresh.
     * Rate-limited: max 1 refresh per 5 minutes per shop.
     */
    public function refreshProducts(Request $request, string $handle)
    {
        $shop = Shop::where('handle', $handle)->where('is_active', true)->first();

        if (!$shop) {
            return response()->json(['error' => 'Shop not found'], 404);
        }

        // Rate limit: prevent abuse (max 1 refresh per 5 min)
        $lockKey = "qb-refresh-lock:{$shop->id}";
        if (\Illuminate\Support\Facades\Cache::has($lockKey)) {
            return response()->json([
                'message' => 'Catalog was recently refreshed. Please wait a few minutes.',
                'status'  => 'throttled',
            ], 429);
        }
        \Illuminate\Support\Facades\Cache::put($lockKey, true, now()->addMinutes(5));

        RefreshProductCacheJob::dispatch($shop->id);

        return response()->json([
            'message' => 'Catalog refresh started',
            'status'  => 'queued',
        ]);
    }

    /**
     * POST /quick-order/{handle}/api/draft-order
     * Create a draft order via SHOPLINE Admin REST API.
     */
    public function draftOrder(Request $request, string $handle)
    {
        $shop = Shop::where('handle', $handle)->where('is_active', true)->first();

        if (!$shop) {
            return response()->json(['error' => 'Shop not found'], 404);
        }

        // Billing check
        if ($this->isBillingBlocked($shop)) {
            return response()->json(['error' => 'Store subscription inactive'], 403);
        }

        $items = $request->input('items', []);
        $email = filter_var($request->input('email'), FILTER_VALIDATE_EMAIL) ?: null;

        if (empty($items)) {
            return response()->json(['error' => 'No items provided'], 400);
        }

        // Build line items for SHOPLINE draft order
        $filePath = "quickb2b/{$shop->handle}/products.json";
        $cache = Storage::exists($filePath) ? json_decode(Storage::get($filePath), true) : [];
        $variantMap = [];
        foreach ($cache as $p) {
            $variantMap[$p['variant_id']] = $p['id'];
        }

        $lineItems = [];
        foreach ($items as $item) {
            $vid = $item['variant_id'] ?? $item['id'] ?? '';
            $lineItems[] = [
                'variant_id'     => $vid,
                'product_id'     => $variantMap[$vid] ?? '',
                'quantity'       => (int) ($item['quantity'] ?? $item['qty'] ?? 1),
                'product_source' => 'main_site',
            ];
        }

        // Large orders → background job
        $draftLimit = 100;
        if (count($lineItems) > $draftLimit) {
            CreateDraftOrderJob::dispatch($shop->id, $lineItems, $email);

            return response()->json([
                'queued'  => true,
                'message' => 'Large order queued. You will receive an invoice at ' . $email,
            ]);
        }

        // Small order → inline
        try {
            $api = new ShoplineApiService($shop);
            $result = $api->createDraftOrder($lineItems, note: 'QuickB2B Order');

            $draftOrder = $result['draft_order'] ?? [];
            $draftOrderId = $draftOrder['id'] ?? null;

            // Send invoice if email provided
            $invoiceSent = false;
            if ($email && $draftOrderId) {
                $api->sendDraftOrderInvoice($draftOrderId, $email);
                $invoiceSent = true;
            }

            return response()->json([
                'draft_order' => $draftOrder,
                'message'     => 'Draft order created' . ($invoiceSent ? ' — invoice sent to ' . $email : ''),
            ]);
        } catch (\Exception $e) {
            Log::error('QuickB2B: Draft order failed', [
                'handle' => $handle,
                'error'  => $e->getMessage(),
            ]);
            return response()->json(['error' => 'Could not create draft order'], 500);
        }
    }

    // ─── Private Helpers ────────────────────────────────────────

    /**
     * Check if billing blocks this shop from using storefront APIs.
     */
    private function isBillingBlocked(Shop $shop): bool
    {
        if (!config('shopline.enable_billing') || !config('shopline.subscription_required')) {
            return false;
        }
        $allowed = array_map('trim', explode(',', (string) config('shopline.billing_allowed_statuses', 'active,grace')));
        return !in_array(strtolower((string) $shop->plan_status), $allowed, true);
    }

    /**
     * Apply shop settings to filter products.
     */
    private function applySettingsFilters(array $products, array $settings): array
    {
        // Hide out-of-stock
        if ($settings['hide_oos'] ?? false) {
            $products = array_values(array_filter($products, function ($p) {
                if (empty($p['inventory_tracked'])) return true; // untracked = always show
                return ($p['inventory'] ?? 0) > 0;
            }));
        }

        // Hide by tags
        $hideTags = $settings['hide_tags'] ?? [];
        if (!empty($hideTags)) {
            $products = array_values(array_filter($products, function ($p) use ($hideTags) {
                $productTags = array_map('trim', explode(',', $p['tags'] ?? ''));
                foreach ($hideTags as $ht) {
                    if (in_array($ht, $productTags)) return false;
                }
                return true;
            }));
        }

        return $products;
    }

    /**
     * Filter products by search query and filter type.
     * Mirrors Shopify QuickB2B filtering logic.
     */
    private function filterProductsBySearch(array $products, string $q, string $filter): array
    {
        if (empty($q)) {
            return $products;
        }

        $q = mb_strtolower($q);

        return array_values(array_filter($products, function ($p) use ($q, $filter) {
            $t = mb_strtolower($p['title'] ?? '');
            $v = mb_strtolower($p['variant_title'] ?? '');
            $s = mb_strtolower($p['sku'] ?? '');
            $r = mb_strtolower($p['vendor'] ?? '');
            $g = mb_strtolower($p['tags'] ?? '');
            $c = $p['collections'] ?? [];

            switch ($filter) {
                case 'sku': return str_contains($s, $q);
                case 'tag': return str_contains($g, $q);
                case 'collection':
                    foreach ($c as $col) { if (str_contains(mb_strtolower($col), $q)) return true; }
                    return false;
                case 'title': return str_contains($t, $q) || str_contains($v, $q);
                default: return str_contains($t, $q) || str_contains($v, $q) || str_contains($s, $q) || str_contains($r, $q);
            }
        }
        ));
    }

}

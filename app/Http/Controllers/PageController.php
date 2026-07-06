<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Services\ShoplineApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PageController extends Controller
{
    const PAGE_TITLE  = 'Quick Order';
    const PAGE_HANDLE = 'quick-order';

    /**
     * POST /page/create
     * One-click setup: create Quick Order page on the store.
     */
    public function createPage(Request $request)
    {
        $shop = request()->get('currentShop');
        if (!$shop) {
            return back()->with('error', 'Shop not found.');
        }

        try {
            $api = new ShoplineApiService($shop);

            // Check if page already exists
            $existing = $api->findQuickOrderPage();
            if ($existing) {
                return back()->with('error', 'A Quick Order page already exists on your store.');
            }

            $redirectUrl = route('quick-order.page', ['handle' => $shop->handle]);

            $bodyHtml = '<!-- ' . ShoplineApiService::PAGE_MARKER . ' -->'
                . '<h1>Express Bulk Order</h1>'
                . '<p>Bulk order products in one click.</p>'
                . '<noscript><meta http-equiv="refresh" content="0;url=' . e($redirectUrl) . '"></noscript>'
                . '<script>window.location.href="' . e($redirectUrl) . '"</script>';

            $result = $api->createPage(self::PAGE_TITLE, self::PAGE_HANDLE, $bodyHtml, true);

            $page = $result['data']['page'] ?? $result['page'] ?? null;
            $pageId = $page['id'] ?? null;

            if (!$pageId) {
                $msg = $result['msg'] ?? 'Unknown error';
                Log::error('QuickB2B: Page creation failed', ['result' => $result]);
                return back()->with('error', 'Page creation failed: ' . $msg);
            }

            // Store page info in shop meta
            $shop->update([
                'quick_order_page_id' => $pageId,
            ]);

            // Add column if not exists (dynamic)
            $this->ensurePageIdColumn();

            Log::info('QuickB2B: Page created successfully', [
                'shop_handle' => $shop->handle,
                'page_id'     => $pageId,
                'page_url'    => $page['url'] ?? '/pages/' . self::PAGE_HANDLE,
            ]);

            return back()->with('success', '✅ Quick Order page created! Add it to your navigation menu: Online Store → Navigation → Add Menu Item → Pages → "' . self::PAGE_TITLE . '"');

        } catch (\Exception $e) {
            Log::error('QuickB2B: Page creation error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Page creation failed: ' . $e->getMessage());
        }
    }

    /**
     * POST /page/delete
     * Delete the Quick Order page from the store.
     */
    public function deletePage(Request $request)
    {
        $shop = request()->get('currentShop');
        if (!$shop) {
            return back()->with('error', 'Shop not found.');
        }

        try {
            $api = new ShoplineApiService($shop);

            $page = $api->findQuickOrderPage();

            if (!$page) {
                return back()->with('error', 'No Quick Order page found on your store.');
            }

            $pageId = $page['id'] ?? '';
            $deleted = $api->deletePage($pageId);

            if ($deleted) {
                $shop->update(['quick_order_page_id' => null]);
                return back()->with('success', '🗑️ Quick Order page deleted. Please also remove it from your navigation menu manually.');
            }

            return back()->with('error', 'Could not delete the page. Please try again.');

        } catch (\Exception $e) {
            Log::error('QuickB2B: Page deletion error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Page deletion failed: ' . $e->getMessage());
        }
    }

    /**
     * POST /page/sync
     * Sync page status with store (check if page still exists on SHOPLINE).
     */
    public function syncPage(Request $request)
    {
        $shop = request()->get('currentShop');
        if (!$shop) {
            return back()->with('error', 'Shop not found.');
        }

        try {
            $api = new ShoplineApiService($shop);
            $page = $api->findQuickOrderPage();

            if ($page) {
                $shop->update(['quick_order_page_id' => $page['id'] ?? null]);
                return back()->with('success', '🔄 Page synced! Status: Live');
            }

            $shop->update(['quick_order_page_id' => null]);
            return back()->with('error', 'No Quick Order page found on your store. Click "Create Page" to set it up.');

        } catch (\Exception $e) {
            return back()->with('error', 'Sync failed: ' . $e->getMessage());
        }
    }

    /**
     * Ensure quick_order_page_id column exists on shops table.
     */
    private function ensurePageIdColumn(): void
    {
        try {
            \Illuminate\Support\Facades\Schema::table('shops', function ($table) {
                if (!\Illuminate\Support\Facades\Schema::hasColumn('shops', 'quick_order_page_id')) {
                    $table->string('quick_order_page_id')->nullable();
                }
            });
        } catch (\Throwable $e) {
            // Column might already exist
        }
    }
}

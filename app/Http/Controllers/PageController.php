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
                // Auto-sync — page exists but DB might be out of sync
                $existingId = $existing['id'] ?? null;
                if ($existingId) {
                    $shop->update(['quick_order_page_id' => $existingId]);
                }
                return back()->with('success', '✅ Quick Order page already exists on your store! <a href="https://' . e($shop->handle) . '.myshopline.com/pages/quick-order" target="_blank">View Page →</a>');
            }

            $redirectUrl = route('quick-order.page', ['handle' => $shop->handle]);

            $bodyHtml = '<!-- ' . ShoplineApiService::PAGE_MARKER . ' -->'
                . '<div id="qb2b-root" style="max-width:100%;margin:0 auto;">'
                . '<iframe id="qb2b-frame" src="' . e($redirectUrl) . '" '
                . 'style="width:100%;min-height:100vh;border:none;overflow:hidden;" '
                . 'scrolling="no" allow="clipboard-write" loading="lazy"></iframe>'
                . '</div>'
                . '<script>'
                . 'window.addEventListener("message",function(e){'
                . 'if(!e.data)return;'
                . 'if(e.data.type==="qb-resize"){'
                . 'var f=document.getElementById("qb2b-frame");'
                . 'if(f&&e.data.height)f.style.height=e.data.height+"px";'
                . 'return;'
                . '}'
                . 'if(e.data.type==="qb-add-to-cart"){'
                . 'var items=e.data.items||[];'
                . 'Promise.all(items.map(function(i){'
                . 'return fetch("/cart/add",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify({id:i.id,quantity:i.qty})});'
                . '})).then(function(){'
                . 'setTimeout(function(){window.location.href="/cart";},500);'
                . '}).catch(function(err){console.error("QB cart error:",err);alert("Could not add to cart. Please try again.");});'
                . '}'
                . '});'
                . '</script>';

            $result = $api->createPage(self::PAGE_TITLE, self::PAGE_HANDLE, $bodyHtml, true);

            // Try multiple response paths for page ID
            $page   = $result['data']['page'] ?? $result['page'] ?? $result['data'] ?? $result;
            $pageId = $page['id'] ?? $page['page_id'] ?? null;

            // Log full response for debugging
            Log::info('QuickB2B: Page create response', [
                'shop_handle' => $shop->handle,
                'result_keys' => array_keys($result),
                'page'         => $page,
            ]);

            if (!$pageId) {
                // API returned success but we couldn't find the page ID
                // Try listing pages to find it
                $found = $api->findQuickOrderPage();
                if ($found && !empty($found['id'])) {
                    $pageId = $found['id'];
                } else {
                    Log::error('QuickB2B: Page created but ID not found', ['result' => $result]);
                    return back()->with('success', '✅ Quick Order page appears to be created! Check your store → Online Store → Pages. (Auto-sync will pick it up)');
                }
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

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Shop;
use App\Models\CancellationSetting;
use App\Models\CancellationReason;
use App\Services\ShoplineApiService;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    public function show(Request $request)
    {
        $shop = $this->getShop($request);
        $settings = CancellationSetting::firstOrCreate(
            ['shop_id' => $shop->id],
            [
                'enabled' => true,
                'auto_refund' => false,
                'eligible_hours' => 24,
                'texts' => [
                    'title' => 'Cancel Order',
                    'description' => 'You can cancel your order below.',
                    'button' => 'Cancel Order',
                    'form_title' => 'Cancel Order',
                    'form_description' => 'Please select a reason for cancellation.',
                    'form_button' => 'Submit',
                    'form_success_message' => 'Your order has been cancelled successfully.',
                    'form_failed_message' => 'Failed to cancel your order. Please contact support.'
                ],
                'design' => [
                    'color' => '#000000'
                ]
            ]
        );
        $reasons = CancellationReason::where('shop_id', $shop->id)
            ->orderBy('order')
            ->get();
        if ($reasons->count() === 0) {
            $defaults = [
                ['name' => 'Changed my mind', 'value' => 'changed_my_mind'],
                ['name' => 'Ordered by mistake', 'value' => 'ordered_by_mistake'],
                ['name' => 'Found a better price', 'value' => 'found_better_price'],
                ['name' => 'Wrong item ordered', 'value' => 'wrong_item_ordered'],
                ['name' => 'Delivery taking too long', 'value' => 'delivery_too_long'],
                ['name' => 'Other', 'value' => 'other#^*'],
            ];
            $i = 0;
            foreach ($defaults as $d) {
                CancellationReason::create([
                    'shop_id' => $shop->id,
                    'name' => $d['name'],
                    'value' => $d['value'] ?? Str::slug($d['name'], '_'),
                    'order' => $i++,
                    'enabled' => true,
                ]);
            }
            $reasons = CancellationReason::where('shop_id', $shop->id)->orderBy('order')->get();
        }
        return response()->json([
            'settings' => $settings,
            'reasons' => $reasons,
            'script_tag_id' => $shop->script_tag_id,
        ]);
    }

    public function update(Request $request)
    {
        $shop = $this->getShop($request);
        $data = $request->validate([
            'enabled' => 'sometimes|boolean',
            'auto_refund' => 'sometimes|boolean',
            'eligible_hours' => 'sometimes|integer|min:0|max:168',
            'texts' => 'sometimes|array',
        ]);
        $settings = CancellationSetting::firstOrCreate(['shop_id' => $shop->id]);
        $settings->fill($data);
        $settings->save();
        return response()->json(['success' => true, 'settings' => $settings]);
    }

    public function updateDesign(Request $request)
    {
        $shop = $this->getShop($request);
        $data = $request->validate([
            'design' => 'required|array',
        ]);
        $settings = CancellationSetting::firstOrCreate(['shop_id' => $shop->id]);
        $settings->design = $data['design'];
        $settings->save();
        return response()->json(['success' => true, 'settings' => $settings]);
    }

    public function enableScriptTag(Request $request)
    {
        $shop = $this->getShop($request);
        $request->validate(['src' => 'required|string']);
        $src = $request->input('src');
        // Try API if enabled and endpoints configured, else fallback to manual snippet
            if (config('shopline.script_tags.enabled')) {
            try {
                if ($shop->script_tag_id) {
                    return response()->json(['success' => true, 'script_tag_id' => $shop->script_tag_id]);
                }
                $api = new ShoplineApiService($shop);
                // Prefer GraphQL Admin API per docs: find a valid displayScope
                $preferred = config('shopline.script_tags.display_scope');
                $scope = null;
                try {
                    $enumVals = $api->getEnumValues('ScriptTagDisplayScope');
                    if (!empty($enumVals)) {
                        if ($preferred && in_array($preferred, $enumVals, true)) {
                            $scope = $preferred;
                        } else {
                            // Common candidates we try in order
                            foreach (['ONLINE_STORE','ALL','ALL_PAGES'] as $cand) {
                                if (in_array($cand, $enumVals, true)) { $scope = $cand; break; }
                            }
                            if (!$scope) { $scope = $enumVals[0]; }
                        }
                    }
                } catch (\Throwable $e) {
                    // If introspection blocked, proceed without displayScope
                }

                $created = $api->createScriptTagGql($src, $scope);
                $id = $created['id'] ?? null;
                // If GraphQL not available, try configured REST endpoint as fallback
                if (!$id) {
                    $resp = $api->createScriptTag($src, ['event' => 'onload']);
                    $id = $resp['script_tag']['id'] ?? $resp['id'] ?? null;
                }
                if ($id) {
                    $shop->script_tag_id = (string)$id;
                    $shop->save();
                    return response()->json(['success' => true, 'script_tag_id' => $shop->script_tag_id]);
                }
            } catch (\Throwable $e) {
                    Log::warning('Script tag API attempt failed', [ 'error' => $e->getMessage() ]);
                    return response()->json(['success' => false, 'message' => 'Failed to enable storefront script. Check API scopes and try again.'], 500);
            }
        }
            return response()->json(['success' => false, 'message' => 'Script tag API disabled.'], 400);
    }

    public function disableScriptTag(Request $request)
    {
        $shop = $this->getShop($request);
        if (!$shop->script_tag_id) {
            return response()->json(['success' => true]);
        }
        $api = new ShoplineApiService($shop);
        try {
            // If it's a GID, use GraphQL; else REST fallback
            if (str_starts_with($shop->script_tag_id, 'gid://')) {
                $api->deleteScriptTagGql($shop->script_tag_id);
            } else {
                $api->deleteScriptTag($shop->script_tag_id);
            }
            $shop->script_tag_id = null;
            $shop->save();
            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            Log::error('Disable script tag failed', ['error' => $e->getMessage()]);
            // Consider it disabled if API unsupported; clear local state
            $shop->script_tag_id = null;
            $shop->save();
            return response()->json(['success' => true]);
        }
    }

    protected function getShop(Request $request): Shop
    {
        $shopHandle = $request->header('X-Shopline-Shop') ?? $request->query('shop') ?? $request->input('shop');
        $shop = Shop::where('handle', $shopHandle)->first();
        if (!$shop) {
            abort(401, 'Shop not found or unauthorized');
        }
        return $shop;
    }
}

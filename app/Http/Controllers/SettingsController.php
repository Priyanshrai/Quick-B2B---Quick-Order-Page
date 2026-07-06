<?php

namespace App\Http\Controllers;

use App\Models\QuickOrderSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    /**
     * GET /settings — Show settings form.
     */
    public function index()
    {
        $shop = request()->get('currentShop');
        $settings = $shop ? QuickOrderSetting::forShop($shop->id) : QuickOrderSetting::defaults();

        return view('settings.index', [
            'shop'     => $shop,
            'settings' => $settings,
        ]);
    }

    /**
     * POST /settings — Save settings.
     */
    public function save(Request $request)
    {
        $shop = request()->get('currentShop');
        if (!$shop) {
            return back()->with('error', 'Shop not found.');
        }

        $validated = $request->validate([
            'min_qty'     => 'nullable|integer|min:1',
            'max_qty'     => 'nullable|integer|min:1',
            'hide_oos'    => 'boolean',
            'hide_sku'    => 'boolean',
            'hide_stock'  => 'boolean',
            'hide_tags'   => 'nullable|string|max:500',
            'show_images' => 'boolean',
        ]);

        $tags = $validated['hide_tags'] ?? '';
        $tagsArray = $tags ? array_map('trim', explode(',', $tags)) : [];
        $tagsArray = array_values(array_filter($tagsArray));

        $settings = [
            'min_qty'     => $validated['min_qty'] ? (int) $validated['min_qty'] : null,
            'max_qty'     => $validated['max_qty'] ? (int) $validated['max_qty'] : null,
            'hide_oos'    => (bool) ($validated['hide_oos'] ?? false),
            'hide_sku'    => (bool) ($validated['hide_sku'] ?? false),
            'hide_stock'  => (bool) ($validated['hide_stock'] ?? false),
            'hide_tags'   => $tagsArray,
            'show_images' => (bool) ($validated['show_images'] ?? false),
        ];

        QuickOrderSetting::updateOrCreate(
            ['shop_id' => $shop->id],
            ['settings' => $settings]
        );

        Log::info('QuickB2B: Settings saved', [
            'shop_handle' => $shop->handle,
            'settings'    => $settings,
        ]);

        return back()->with('success', '✅ Settings saved! Changes are live on your Quick Order page.');
    }
}

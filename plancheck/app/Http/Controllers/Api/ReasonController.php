<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Shop;
use App\Models\CancellationReason;

class ReasonController extends Controller
{
    public function index(Request $request)
    {
        $shop = $this->getShop($request);
        $reasons = CancellationReason::where('shop_id', $shop->id)
            ->orderBy('order')
            ->get();
        return response()->json(['reasons' => $reasons]);
    }

    public function store(Request $request)
    {
        $shop = $this->getShop($request);
        $isUpdate = $request->filled('id');
        $rules = [
            'id' => 'sometimes|integer|exists:cancellation_reasons,id',
            'order' => 'sometimes|integer|min:0',
            'enabled' => 'sometimes|boolean',
        ];
        if ($isUpdate) {
            $rules['name'] = 'sometimes|string|max:255';
            $rules['value'] = 'sometimes|string|max:255';
        } else {
            $rules['name'] = 'required|string|max:255';
            $rules['value'] = 'required|string|max:255';
        }
        $data = $request->validate($rules);

        $reason = isset($data['id'])
            ? CancellationReason::where('shop_id', $shop->id)->findOrFail($data['id'])
            : new CancellationReason(['shop_id' => $shop->id]);

        $reason->fill($data);
        $reason->shop_id = $shop->id;
        $reason->save();

        return response()->json(['success' => true, 'reason' => $reason]);
    }

    public function sort(Request $request)
    {
        $shop = $this->getShop($request);
        $items = $request->validate([
            'orders' => 'required|array',
            'orders.*.id' => 'required|integer|exists:cancellation_reasons,id',
            'orders.*.order' => 'required|integer|min:0',
        ]);
        foreach ($items['orders'] as $item) {
            CancellationReason::where('shop_id', $shop->id)
                ->where('id', $item['id'])
                ->update(['order' => $item['order']]);
        }
        return response()->json(['success' => true]);
    }

    public function destroy(Request $request, int $id)
    {
        $shop = $this->getShop($request);
        $deleted = CancellationReason::where('shop_id', $shop->id)->where('id', $id)->delete();
        return response()->json(['success' => (bool)$deleted]);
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

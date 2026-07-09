<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Shop;
use App\Services\ShoplineApiService;
use App\Models\OrderCancellation;
use Illuminate\Support\Facades\Log;
use App\Exceptions\ShoplineApiException;

class OrderCancellationController extends Controller
{
    protected function mapRefundStatus(?string $status): string
    {
        $s = strtolower((string)$status);
        if (in_array($s, ['refunded', 'full', 'fully_refunded'], true)) return 'full';
        if (in_array($s, ['partially_refunded', 'partial'], true)) return 'partial';
        return 'pending';
    }

    protected function normalizeRecord(array $record): array
    {
        $record['refund_status'] = $this->mapRefundStatus($record['refund_status'] ?? null);
        // Normalize order_status
        $os = strtolower((string)($record['order_status'] ?? ''));
        $record['order_status'] = str_contains($os, 'cancel') ? 'canceled' : ($os ?: 'pending');
        // Ensure products as array
        $record['products'] = $record['products'] ?? [];
        // Ensure date ISO string
        if (!empty($record['date'])) {
            try { $record['date'] = (string)\Illuminate\Support\Carbon::parse($record['date'])->toISOString(); } catch (\Throwable $e) {}
        }
        return $record;
    }
    // Fetch paginated order cancellation records from local DB (fallback to Shopline if empty)
    public function index(Request $request)
    {
        try {
            $page = (int) $request->query('page', 0);
            $limit = 10;
            $query = OrderCancellation::query();
            $total = $query->count();
            $records = $query->orderByDesc('date')->offset($page * $limit)->limit($limit)->get();
            $totalPages = ceil($total / $limit);

            // No fallback: show only app cancellation records. If none, return empty list.

            // Normalize only if these are Eloquent models; fallback path already normalized
            if ($total > 0 && method_exists($records, 'first') && $records->first() instanceof OrderCancellation) {
                $records = $records->map(function($r){ return $this->normalizeRecord($r->toArray()); });
            }

            return response()->json([
                'records' => $records,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $totalPages,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch order cancellation records', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to fetch records'], 500);
        }
    }

    // Search records (by order name, status, refund status) in local DB
    public function search(Request $request)
    {
        try {
            $page = (int) $request->query('page', 0);
            $limit = 10;
            $query = OrderCancellation::query();
            if ($request->order_name) {
                $query->where('order_name', 'like', '%' . $request->order_name . '%');
            }
            if ($request->order_status && $request->order_status !== 'all') {
                $query->where('order_status', $request->order_status);
            }
            if ($request->refund_status && $request->refund_status !== 'all') {
                // Map filter to underlying stored values
                $map = [
                    'full' => ['refunded','full','fully_refunded'],
                    'partial' => ['partially_refunded','partial'],
                    'pending' => ['pending','paid','authorized','partially_paid'],
                ];
                $vals = $map[$request->refund_status] ?? [$request->refund_status];
                $query->whereIn('refund_status', $vals);
            }
            $total = $query->count();
            $records = $query->orderByDesc('date')->offset($page * $limit)->limit($limit)->get();
            $totalPages = ceil($total / $limit);

            // Normalize output
            $records = $records->map(function($r){ return $this->normalizeRecord($r->toArray()); });

            return response()->json([
                'records' => $records,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $totalPages,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to search order cancellation records', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to search records'], 500);
        }
    }

    // Cancel an order and store in local DB
    public function cancel(Request $request, $orderId)
    {
        try {
            $shop = $this->getShop($request);
            $api = new ShoplineApiService($shop);
            $body = [
                'email' => true,
                'cancel_reason' => 'customer',
            ];
            $api->cancelOrder((string)$orderId, $body);

            // Optionally, fetch order details and store in local DB
            $orderData = $api->getOrder((string)$orderId);
            if ($orderData) {
                OrderCancellation::updateOrCreate(
                    ['order_id' => $orderId],
                    [
                        'order_name' => $orderData['name'] ?? null,
                        'date' => $orderData['created_at'] ?? now(),
                        'customer_email' => $orderData['email'] ?? null,
                        'products' => $orderData['line_items'] ?? [],
                        'price' => $orderData['total_price'] ?? null,
                        'refund_status' => $orderData['financial_status'] ?? null,
                        'order_status' => 'canceled',
                        'reason' => $orderData['cancel_reason'] ?? '',
                    ]
                );
            }
            return response()->json(['success' => true]);
        } catch (ShoplineApiException $e) {
            $msg = $e->responseBody ?: $e->getMessage();
            // Friendly messaging for delivered/fulfilled or non-cancellable orders
            if (str_contains(strtolower($msg), 'not allow cancelled') || in_array($e->status, [400, 409, 422])) {
                return response()->json(['success' => false, 'message' => 'Order cannot be cancelled (fulfilled/delivered).'], 422);
            }
            Log::error('Failed to cancel order', ['order_id' => $orderId, 'status' => $e->status, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to cancel order. Please try again.'], 500);
        } catch (\Exception $e) {
            Log::error('Failed to cancel order', ['order_id' => $orderId, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to cancel order. Please try again.'], 500);
        }
    }

    // Delete a record from local DB
    public function destroy(Request $request, $orderId)
    {
        $deleted = OrderCancellation::where('order_id', $orderId)->delete();
        return response()->json(['success' => (bool)$deleted]);
    }

    // Helper to get the current shop (replace with your own logic as needed)
    protected function getShop(Request $request): Shop
    {
        // Example: get shop by subdomain or session
        // Replace with your actual shop resolution logic
        $shopHandle = $request->header('X-Shopline-Shop') ?? $request->query('shop');
        $shop = Shop::where('handle', $shopHandle)->first();
        if (!$shop) {
            abort(401, 'Shop not found or unauthorized');
        }
        return $shop;
    }
}

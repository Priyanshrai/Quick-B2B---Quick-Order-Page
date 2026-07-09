<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shop;
use App\Models\OrderCancellation;
use App\Models\CancellationSetting;
use App\Models\CancellationReason;
use App\Services\ShoplineApiService;
use Illuminate\Support\Facades\Log;
use App\Exceptions\ShoplineApiException;
use Illuminate\Support\Str;
use Carbon\Carbon;

class StorefrontController extends Controller
{
    // Returns eligibility, reasons, and design for the cancel form
    public function getData(Request $request)
    {
        try {
            $shop = $this->resolveShop($request);
            $settings = CancellationSetting::firstOrCreate(['shop_id' => $shop->id], [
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
                    'form_failed_message' => 'Failed to cancel your order. Please contact support.',
                    'form_already_cancelled_message' => 'This order has already been cancelled.',
                    'form_window_expired_message' => 'The cancellation window has expired for this order.'
                ],
                'design' => [ 'color' => '#000000' ]
            ]);

            if (!$settings->enabled) {
                return response()->json([
                    'status' => 1,
                    'message' => 'Order cancellation is currently disabled.'
                ]);
            }

            // Only show widget on order pages. If no order identifier from page, do not render.
            $identifier = trim((string)($request->input('checkout_token') ?? ''));
            if ($identifier === '') {
                return response()->json(['status' => 0]);
            }

            $reasons = CancellationReason::where('shop_id', $shop->id)
                ->where('enabled', true)
                ->orderBy('order')
                ->get(['name', 'value'])
                ->map(fn ($r) => ['name' => $r->name, 'value' => $r->value])
                ->values()
                ->all();
            if (empty($reasons)) {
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
                    CancellationReason::firstOrCreate([
                        'shop_id' => $shop->id,
                        'value' => $d['value'] ?? Str::slug($d['name'], '_')
                    ], [
                        'name' => $d['name'],
                        'order' => $i++,
                        'enabled' => true,
                    ]);
                }
                $reasons = CancellationReason::where('shop_id', $shop->id)->where('enabled', true)->orderBy('order')->get(['name','value'])->map(fn($r)=>['name'=>$r->name,'value'=>$r->value])->all();
            }

            $texts = $settings->texts ?? [];

            return response()->json([
                'status' => 2,
                'title' => $texts['title'] ?? 'Cancel Order',
                'description' => $texts['description'] ?? 'You can cancel your order below.',
                'button' => $texts['button'] ?? 'Cancel Order',
                'form_title' => $texts['form_title'] ?? 'Cancel Order',
                'form_description' => $texts['form_description'] ?? 'Please select a reason for cancellation.',
                'form_button' => $texts['form_button'] ?? 'Submit',
                'form_success_message' => $texts['form_success_message'] ?? 'Your order has been cancelled successfully.',
                'form_failed_message' => $texts['form_failed_message'] ?? 'Failed to cancel your order. Please contact support.',
                'form_already_cancelled_message' => $texts['form_already_cancelled_message'] ?? 'This order has already been cancelled.',
                'form_window_expired_message' => $texts['form_window_expired_message'] ?? 'The cancellation window has expired for this order.',
                'color' => ($settings->design['color'] ?? '#000000'),
                'form_reason' => $reasons,
            ]);
        } catch (\Throwable $e) {
            Log::error('Storefront getData failed', ['error' => $e->getMessage()]);
            return response()->json(['status' => 1, 'message' => 'Service unavailable'], 503);
        }
    }

    // Processes cancellation request from storefront
    public function submitCancel(Request $request)
    {
        $data = $request->validate([
            'shop' => 'required|string',
            'name' => 'required|string', // checkout token or order identifier
            'date' => 'required',
            'reason' => 'required|string',
        ]);

        try {
            $shop = $this->resolveShop($request);
            $settings = CancellationSetting::firstOrCreate(['shop_id' => $shop->id]);

            $orderIdentifier = $data['name'];
            $orderIdForApi = preg_match('/^\d+$/', $orderIdentifier) ? (string)$orderIdentifier : null;

            $api = new ShoplineApiService($shop);

            // Enforce time window before attempting cancellation
            if (($settings->eligible_hours ?? 0) > 0 && $orderIdForApi) {
                try {
                    $order = $api->getOrder($orderIdForApi);
                    $createdAt = $order['created_at'] ?? ($order['processed_at'] ?? null);
                    if ($createdAt) {
                        $diffHours = Carbon::parse($createdAt)->diffInHours(Carbon::now());
                        if ($diffHours > (int)$settings->eligible_hours) {
                            return response()->json(['code' => 'WINDOW_EXPIRED']);
                        }
                    }
                } catch (\Throwable $e) {
                    // If we cannot fetch order, proceed without blocking
                }
            }

            // Try cancel via API if we have a numeric order id
            if ($orderIdForApi) {
                try {
                    $api->cancelOrder($orderIdForApi, [
                        'email' => true,
                        'cancel_reason' => 'customer',
                    ]);

                    if ($settings->auto_refund ?? false) {
                        // Full refund: build payload per Shopline docs using order details
                        $order = $api->getOrder($orderIdForApi) ?? [];
                        $lineItems = [];
                        foreach (($order['line_items'] ?? []) as $li) {
                            $lineItems[] = [
                                'line_item_id' => $li['id'] ?? null,
                                'quantity' => $li['quantity'] ?? 0,
                                'restock_type' => 'no_restock',
                                'type' => 'Unshipped'
                            ];
                        }
                        $payment = $order['payment_details'][0] ?? [];
                        $gateway = ($order['payment_gateway_names'][0] ?? null);
                        $currency = $order['presentment_currency'] ?? ($order['currency'] ?? null);
                        $amount = (string)($payment['pay_amount'] ?? ($order['current_total_price'] ?? $order['subtotal_price'] ?? ''));
                        $transactions = [];
                        if ($amount !== '' && $currency) {
                            $transactions[] = [
                                'id' => $payment['pay_seq'] ?? null,
                                'kind' => 'refund',
                                'type' => true,
                                'amount' => (string)$amount,
                                'currency' => $currency,
                                'gateway' => $gateway,
                            ];
                        }
                        $payload = [
                            'order_id' => $orderIdForApi,
                            'refund_line_items' => $lineItems,
                            'shipping' => [ 'full_refund' => true ],
                            'transactions' => $transactions,
                            'note' => 'Automatic refund from cancellation widget',
                            'notify' => true,
                        ];
                        try {
                            $api->createRefund($orderIdForApi, $payload);
                        } catch (\Throwable $e) {
                            // Fallback: retry with amount-only refund to bypass SKU constraints
                            $msg = strtolower($e->getMessage());
                            $skuLimit = str_contains($msg, 'sku limit') || str_contains($msg, 'exceeded the sku');
                            if ($skuLimit) {
                                try {
                                    $fallback = [
                                        'order_id' => $orderIdForApi,
                                        // No refund_line_items, just refund the amount via transaction
                                        'transactions' => $transactions,
                                        'shipping' => [ 'full_refund' => true ],
                                        'note' => 'Automatic refund (amount-only fallback)',
                                        'notify' => true,
                                    ];
                                    $api->createRefund($orderIdForApi, $fallback);
                                } catch (\Throwable $e2) {
                                    Log::warning('Auto-refund fallback failed', ['order_id' => $orderIdForApi, 'error' => $e2->getMessage()]);
                                }
                            } else {
                                Log::warning('Auto-refund failed', ['order_id' => $orderIdForApi, 'error' => $e->getMessage()]);
                            }
                        }
                    }
                } catch (ShoplineApiException $e) {
                    // Non-cancellable orders: specialize 'already cancelled' case for better UX
                    $msg = strtolower($e->getMessage());
                    if ($e->status == 422 && (str_contains($msg, 'has been cancelled') || str_contains($msg, 'not allow cancelled'))) {
                        return response()->json(['code' => 'ALREADY_CANCELLED']);
                    }
                    if (in_array($e->status, [400, 409, 422])) {
                        return response()->json(false);
                    }
                    Log::warning('Cancel API failed for storefront, proceeding to record only', [
                        'order_identifier' => $orderIdentifier,
                        'error' => $e->getMessage()
                    ]);
                } catch (\Throwable $e) {
                    Log::warning('Cancel API failed for storefront, proceeding to record only', [
                        'order_identifier' => $orderIdentifier,
                        'error' => $e->getMessage()
                    ]);
                }
            } else {
                Log::info('Storefront cancel without numeric order id; storing record only', [
                    'order_identifier' => $orderIdentifier
                ]);
            }

            // Create local record (best effort)
            OrderCancellation::updateOrCreate(
                ['order_id' => $orderIdentifier],
                [
                    'order_name' => $orderIdentifier,
                    'date' => now(),
                    'customer_email' => null,
                    'products' => [],
                    'price' => null,
                    'refund_status' => ($settings->auto_refund ?? false) ? 'pending' : 'pending',
                    'order_status' => 'canceled',
                    'reason' => $data['reason'],
                ]
            );

            return response()->json(true);
        } catch (\Throwable $e) {
            Log::error('Storefront submitCancel failed', ['error' => $e->getMessage()]);
            return response()->json(false);
        }
    }

    protected function resolveShop(Request $request): Shop
    {
        $shopHost = $request->input('shop') ?? $request->header('X-Shopline-Shop');
        if (!$shopHost) {
            abort(422, 'Missing shop');
        }
        // Extract handle from host like handle.myshopline.com
        $handle = $shopHost;
        if (str_contains($shopHost, '.')) {
            $handle = explode('.', $shopHost)[0];
        }
        $shop = Shop::where('handle', $handle)->first();
        if (!$shop) {
            abort(401, 'Shop not found');
        }
        return $shop;
    }
}

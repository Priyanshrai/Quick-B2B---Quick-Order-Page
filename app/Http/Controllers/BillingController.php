<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BillingController extends Controller
{
    /**
     * Manually sync subscription status from the Shopline Partner API.
     *
     * Shopline's appsubscription/create webhook does not fire for free trials,
     * so merchants on a trial would always be blocked by the billing gate.
     * This endpoint queries the Partner API directly and activates the shop
     * if an active subscription is found.
     *
     * Route: GET /billing/sync?handle={handle}
     */
    public function syncSubscription(Request $request)
    {
        $handle = $request->query('handle');

        if (!$handle) {
            return redirect()->route('home')->with('error', 'Missing shop handle.');
        }

        $shop = Shop::where('handle', $handle)->where('is_active', true)->first();

        if (!$shop) {
            return redirect()->route('home')->with('error', 'Shop not found.');
        }

        $partnerToken = config('shopline.partner_token');
        $appKey       = config('shopline.app_key');

        if (!$partnerToken || !$appKey) {
            Log::error('BillingController::syncSubscription — partner_token or app_key not configured');
            return redirect()->route('billing.required', ['handle' => $handle])
                ->with('sync_message', 'Billing sync is not configured. Please contact support.');
        }

        try {
            $response = Http::withHeaders([
                'X-Shopline-Access-Token' => $partnerToken,
                'Content-Type'            => 'application/json',
            ])->get('https://partner.myshopline.com/v20220901/app_subscribe/list.json', [
                'app_key'      => $appKey,
                'handle'       => $handle,
                'sub_status'   => 'active',
                'service_type' => 1,
                'page_num'     => 1,
                'page_size'    => 10,
            ]);

            Log::info('Partner API subscription sync', [
                'handle'  => $handle,
                'status'  => $response->status(),
                'body'    => $response->json(),
            ]);

            if ($response->failed()) {
                Log::error('Partner API request failed', [
                    'handle' => $handle,
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return redirect()->route('billing.required', ['handle' => $handle])
                    ->with('sync_message', 'Could not reach billing server. Please try again later.');
            }

            $subscriptions = $response->json('subscriptions.data') ?? [];
            $activeSub = collect($subscriptions)->first(fn($sub) =>
                ($sub['sub_status'] ?? '') === 'active'
            );

            if ($activeSub) {
                // end_at is in MILLISECONDS — use createFromTimestampMs not createFromTimestamp
                $endAt = isset($activeSub['end_at'])
                    ? Carbon::createFromTimestampMs($activeSub['end_at'])
                    : null;

                $shop->forceFill([
                    'plan_status'  => 'active',
                    'plan_name'    => $activeSub['spu_key'] ?? config('shopline.spu_key'),
                    'plan_ends_at' => $endAt,
                ])->save();

                Log::info('Shop activated via Partner API sync', [
                    'handle'       => $handle,
                    'plan_name'    => $shop->plan_name,
                    'plan_ends_at' => $endAt,
                ]);

                return redirect()->route('dashboard', ['handle' => $handle]);
            }

        } catch (\Throwable $e) {
            Log::error('BillingController::syncSubscription exception', [
                'handle' => $handle,
                'error'  => $e->getMessage(),
            ]);
        }

        return redirect()->route('billing.required', ['handle' => $handle])
            ->with('sync_message', 'No active subscription found. Please subscribe first, then click the activation button.');
    }
}

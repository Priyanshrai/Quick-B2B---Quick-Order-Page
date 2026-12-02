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
     * Sync subscription status from the Shopline Partner API.
     *
     * Per the Partner API & Webhook Reference doc:
     *   - Base URL: https://partner.myshopline.com
     *   - Auth: X-Shopline-Access-Token header
     *   - The appsubscription/create webhook fires for BOTH paid AND trial
     *     subscriptions, so the webhook is the primary activation path.
     *     This endpoint is the fallback for cases where the webhook was missed.
     *
     * Per the Subscription Rules doc, a merchant has ONE active subscription
     * with sub_status of either 'active' OR 'trialing'. Both are valid.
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
            Log::error('BillingController: partner_token or app_key not configured');
            return redirect()->route('billing.required', ['handle' => $handle])
                ->with('sync_message', 'Billing sync is not configured. Please contact support.');
        }

        try {
            // Per "Query Single Store Subscription Information" API:
            // filter by handle and service_type (1 = app plan).
            // Do NOT pre-filter sub_status — we accept both 'active' and 'trialing'.
            $response = Http::withHeaders([
                'X-Shopline-Access-Token' => $partnerToken,
                'Content-Type'            => 'application/json',
            ])->get('https://partner.myshopline.com/v20220901/app_subscribe/list.json', [
                'app_key'      => $appKey,
                'handle'       => $handle,
                'service_type' => 1,
                'page_num'     => 1,
                'page_size'    => 10,
            ]);

            Log::info('Partner API subscription sync', [
                'handle' => $handle,
                'status' => $response->status(),
                'body'   => $response->json(),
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

            // Per SHOPLINE "Subscription Rules and Restrictions" doc, sub_status
            // values are: pending | active | expired | unactive | cancelled
            //   - active  : paid and within the valid period
            //   - expired : cycle ended but STILL inside the grace period -> keep access
            //   - unactive: grace period already ended -> no access
            // There is no "trialing" status: a trial is `type: trial` + `sub_status: active`.
            $activeSub = collect($subscriptions)->first(fn($sub) =>
                in_array($sub['sub_status'] ?? '', ['active', 'expired'], true)
            );

            if ($activeSub) {
                // Per Overview doc: spu_key = plan product identifier
                // Per Partner API doc: end_at is a 13-digit millisecond timestamp
                $endAt = isset($activeSub['end_at'])
                    ? Carbon::createFromTimestampMs((int) $activeSub['end_at'])
                    : null;

                // "expired" means the merchant is inside the grace period
                $isGrace = ($activeSub['sub_status'] ?? '') === 'expired';

                $shop->forceFill([
                    'plan_status'  => $isGrace ? 'grace' : 'active',
                    'plan_name'    => $activeSub['spu_key'] ?? config('shopline.spu_key'),
                    'plan_ends_at' => $endAt,
                ])->save();

                Log::info('Shop activated via Partner API sync', [
                    'handle'       => $handle,
                    'sub_status'   => $activeSub['sub_status'] ?? null,
                    'plan_status'  => $shop->plan_status,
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
            ->with('sync_message', 'No active subscription found. Please subscribe first, then click "Refresh & Activate".');
    }
}

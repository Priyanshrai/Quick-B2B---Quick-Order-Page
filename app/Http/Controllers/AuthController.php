<?php

namespace App\Http\Controllers;

use App\Jobs\SetupShopWebhooksJob;
use App\Models\Shop;
use App\Services\WebhookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function install(Request $request)
    {
        $appKey = $request->query('appkey');
        $handle = $request->query('handle');
        $timestamp = $request->query('timestamp');
        $sign = $request->query('sign');

        if (!$appKey || !$handle || !$timestamp || !$sign) {
            return response()->json([
                'error' => 'Missing required parameters',
                'required' => ['appkey', 'handle', 'timestamp', 'sign']
            ], 400);
        }

        $appSecret = config('shopline.app_secret');

        if (!$this->verifySignature($request->query(), $appSecret, $sign)) {
            return response()->json(['error' => 'Invalid signature'], 403);
        }

        $authUrl = $this->buildAuthorizationUrl($handle, $appKey);

        return view('auth.redirect', [
            'handle' => $handle,
            'appKey' => $appKey,
            'authUrl' => $authUrl,
        ]);
    }

    protected function buildAuthorizationUrl(string $handle, string $appKey): string
    {
        $params = http_build_query([
            'appKey' => $appKey,
            'responseType' => 'code',
            'scope' => config('shopline.scopes'),
            'redirectUri' => route('auth.callback'),
        ]);

        return "https://{$handle}.myshopline.com/admin/oauth-web/#/oauth/authorize?{$params}";
    }

    public function callback(Request $request)
    {
        $code = $request->query('code');
        $handle = $request->query('handle');
        $timestamp = $request->query('timestamp');
        $sign = $request->query('sign');
        $lang = $request->query('lang', 'en');

        if (!$code || !$handle) {
            return response()->json(['error' => 'Missing authorization code or handle'], 400);
        }

        $appSecret = config('shopline.app_secret');

        if (!$this->verifySignature($request->query(), $appSecret, $sign)) {
            return response()->json(['error' => 'Invalid signature'], 403);
        }

        try {
            $tokenData = $this->exchangeCodeForToken($code, $handle);

            $shop = Shop::updateOrCreate(
                ['handle' => $handle],
                [
                    'shop_name' => $handle,
                    'access_token' => $tokenData['access_token'],
                    'token_expires_at' => now()->addHours(config('shopline.token_expiry_hours')),
                    'scopes' => config('shopline.scopes'),
                    'lang' => $lang,
                    'is_active' => true,
                ]
            );

            // Per SHOPLINE "Subscription Rules and Restrictions":
            // uninstalling an app does NOT cancel a paid App Plan — the plan keeps
            // running until the current billing cycle ends. So on reinstall we must
            // restore storefront access if the paid period has not expired yet,
            // otherwise the merchant stays blocked despite having a valid plan.
            if (!$shop->wasRecentlyCreated) {
                $paidPeriodStillRunning = $shop->plan_ends_at && $shop->plan_ends_at->isFuture();
                $currentlyBlocked = !in_array(
                    strtolower((string) $shop->plan_status),
                    ['active', 'grace'],
                    true
                );

                if ($paidPeriodStillRunning && $currentlyBlocked) {
                    $shop->forceFill(['plan_status' => 'active'])->save();

                    Log::info('Reinstall: restored plan access (paid period still running)', [
                        'handle'       => $shop->handle,
                        'plan_status'  => $shop->plan_status,
                        'plan_ends_at' => $shop->plan_ends_at,
                    ]);
                }
            }

            // Dispatch job to setup webhooks on installation
            // Delay by 5 seconds to ensure token is fully activated
            SetupShopWebhooksJob::dispatch(
                $shop->id,
                WebhookService::getWebhooks(),
                'setup'
            )->delay(now()->addSeconds(5));

            // Create storefront access token for cart/checkout operations
            try {
                $api = new \App\Services\ShoplineApiService($shop);
                $storefrontToken = $api->createStorefrontToken();

                $shop->update([
                    'storefront_access_token' => $storefrontToken['access_token'],
                    'storefront_token_id'     => $storefrontToken['id'] ?? null,
                    'storefront_token_scope'  => $storefrontToken['access_scope'] ?? null,
                ]);
            } catch (\Exception $e) {
                // Don't block install — storefront token can be created later
                \Illuminate\Support\Facades\Log::warning('Storefront token creation deferred', [
                    'handle' => $handle,
                    'error'  => $e->getMessage(),
                ]);
            }

            // Redirect to home with handle parameter for multi-tenant identification
            return redirect()->route('home', ['handle' => $handle]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Authorization failed: ' . $e->getMessage()], 500);
        }
    }

    protected function exchangeCodeForToken(string $code, string $handle): array
    {
        $appKey = config('shopline.app_key');
        $appSecret = config('shopline.app_secret');
        $timestamp = now()->timestamp * 1000;

        $requestBody = json_encode(['code' => $code]);
        $sign = hash_hmac('sha256', $requestBody . $timestamp, $appSecret);

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'appkey' => $appKey,
            'timestamp' => (string)$timestamp,
            'sign' => $sign,
        ])->post("https://{$handle}.myshopline.com/admin/oauth/token/create", [
            'code' => $code,
        ]);

        if ($response->failed()) {
            throw new \Exception('Failed to exchange code for token: ' . $response->body());
        }

        $responseData = $response->json();

        if (isset($responseData['data']['accessToken'])) {
            return [
                'access_token' => $responseData['data']['accessToken'],
                'expire_time' => $responseData['data']['expireTime'] ?? null,
                'scope' => $responseData['data']['scope'] ?? null,
            ];
        }

        throw new \Exception('Invalid token response format: ' . json_encode($responseData));
    }

    protected function verifySignature(array $params, string $appSecret, string $receivedSign): bool
    {
        $timestamp = $params['timestamp'] ?? null;
        $appKey = $params['appkey'] ?? $params['appKey'] ?? null;

        if (!$timestamp || !$appKey) {
            return false;
        }

        $paramsForSignature = $params;
        unset($paramsForSignature['sign']);
        unset($paramsForSignature['appkey']);
        $paramsForSignature['appkey'] = $appKey;
        $paramsForSignature['timestamp'] = $timestamp;
        ksort($paramsForSignature);

        $signPairs = [];
        foreach ($paramsForSignature as $key => $value) {
            if ($value !== null && $value !== '') {
                $signPairs[] = $key . '=' . $value;
            }
        }

        $expectedSign = hash_hmac('sha256', implode('&', $signPairs), $appSecret);

        return hash_equals($expectedSign, $receivedSign);
    }
}

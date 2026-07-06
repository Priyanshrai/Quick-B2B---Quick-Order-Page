<?php

namespace App\Http\Middleware;

use App\Models\Shop;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateShopline
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Extract handle from request parameters
        $handle = $this->extractHandle($request);

        if (!$handle) {
            Log::warning('No shop handle found in request', [
                'url' => $request->fullUrl(),
                'params' => $request->query()
            ]);

            return $this->unauthorizedResponse($request, 'Shop identifier not found in request.');
        }

        // Verify signature if present (for requests from SHOPLINE)
        if ($request->has('sign') && $request->has('timestamp')) {
            if (!$this->verifySignature($request)) {
                Log::warning('Invalid signature for shop', ['handle' => $handle]);
                return $this->unauthorizedResponse($request, 'Invalid request signature.');
            }
        }

        // Retrieve shop from database
        $shop = Shop::where('handle', $handle)
            ->where('is_active', true)
            ->first();

        if (!$shop) {
            Log::warning('Shop not found or inactive', ['handle' => $handle]);
            return $this->unauthorizedResponse($request, 'Shop not found or inactive. Please install the app.');
        }

        // Check if token is expired
        if ($shop->isTokenExpired()) {
            Log::info('Shop token expired, attempting refresh', ['handle' => $handle]);

            // Try to refresh the token
            try {
                $shop->refreshAccessToken();
                Log::info('Token refreshed successfully after expiry', ['handle' => $handle]);
            } catch (\Exception $e) {
                Log::error('Failed to refresh expired token', [
                    'handle' => $handle,
                    'error' => $e->getMessage()
                ]);
                return $this->unauthorizedResponse($request, 'Access token has expired and could not be refreshed. Please reinstall the app.');
            }
        }

        // Proactively refresh token if expiring soon (within 1 hour)
        if ($shop->isTokenExpiringSoon()) {
            Log::info('Token expiring soon, refreshing proactively', [
                'handle' => $handle,
                'expires_at' => $shop->token_expires_at
            ]);
            $shop->refreshTokenIfNeeded();
        }

        // Attach shop to request for use in controllers
        $request->merge(['currentShop' => $shop]);
        $request->attributes->set('shop', $shop);

        // Make shop available in views
        view()->share('shop', $shop);       

        return $next($request);
    }

    /**
     * Extract shop handle from various possible request parameters
     */
    protected function extractHandle(Request $request): ?string
    {
        // Try direct handle parameter first (primary method)
        if ($request->has('handle')) {
            return $request->query('handle');
        }

        // Try alternative parameter names
        $possibleParams = ['shop', 'shop_handle', 'merchant_handle'];
        foreach ($possibleParams as $param) {
            if ($request->has($param)) {
                return $request->query($param);
            }
        }

        // Try to extract from host parameter (base64 encoded)
        if ($request->has('host')) {
            $host = $request->query('host');
            $decodedHost = base64_decode($host, true);
            if ($decodedHost && str_contains($decodedHost, '.myshopline.com')) {
                return explode('.', $decodedHost)[0];
            }
        }

        return null;
    }

    /**
     * Verify SHOPLINE request signature
     */
    protected function verifySignature(Request $request): bool
    {
        $appSecret = config('shopline.app_secret');
        $receivedSign = $request->query('sign');
        $timestamp = $request->query('timestamp');
        $appKey = $request->query('appkey') ?? $request->query('appKey');

        if (!$timestamp || !$appKey || !$receivedSign) {
            return false;
        }

        // Build signature parameters
        $params = $request->query();
        unset($params['sign']);
        unset($params['appkey']);
        $params['appkey'] = $appKey;
        $params['timestamp'] = $timestamp;
        ksort($params);

        // Build signature string
        $signPairs = [];
        foreach ($params as $key => $value) {
            if ($value !== null && $value !== '') {
                // Skip arrays (some query params might be arrays)
                if (is_array($value)) {
                    continue;
                }
                $signPairs[] = $key . '=' . $value;
            }
        }

        $expectedSign = hash_hmac('sha256', implode('&', $signPairs), $appSecret);

        return hash_equals($expectedSign, $receivedSign);
    }

    /**
     * Return appropriate unauthorized response
     */
    protected function unauthorizedResponse(Request $request, string $message): Response
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => $message
            ], 401);
        }

        return redirect()->route('home')->with('error', $message);
    }
}

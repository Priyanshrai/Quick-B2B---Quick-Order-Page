<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class VerifyShoplineWebhook
{
    /**
     * Handle an incoming webhook request and verify its HMAC signature
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip verification in local development if configured
        if (config('app.env') === 'local' && config('shopline.skip_webhook_verification', false)) {
            Log::warning('Webhook signature verification skipped (local development mode)');
            return $next($request);
        }

        $signature = $request->header('X-Shopline-Hmac-Sha256');

        if (!$signature) {
            Log::warning('Webhook rejected: Missing signature', [
                'url' => $request->url(),
                'headers' => $request->headers->all()
            ]);

            return response()->json([
                'error' => 'Missing webhook signature'
            ], 401);
        }

        $appSecret = config('shopline.app_secret');
        $payload = $request->getContent();

        // Calculate expected signature
        // SHOPLINE uses HMAC-SHA256 and returns hex string (not base64)
        $expectedSignature = hash_hmac('sha256', $payload, $appSecret);

        // Verify signature using timing-attack-safe comparison
        if (!hash_equals($expectedSignature, $signature)) {
            Log::warning('Webhook rejected: Invalid signature', [
                'url' => $request->url(),
                'received_signature' => substr($signature, 0, 20) . '...',
                'expected_signature' => substr($expectedSignature, 0, 20) . '...',
                'shop_domain' => $request->header('X-Shopline-Shop-Domain')
            ]);

            return response()->json([
                'error' => 'Invalid webhook signature'
            ], 403);
        }

        Log::info('Webhook signature verified successfully', [
            'topic' => $request->header('X-Shopline-Topic'),
            'shop_domain' => $request->header('X-Shopline-Shop-Domain')
        ]);

        return $next($request);
    }
}

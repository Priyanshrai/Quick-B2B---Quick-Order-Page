<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Shop extends Model
{
    protected $fillable = [
        'handle',
        'shop_name',
        'access_token',
        'token_expires_at',
        'scopes',
        'lang',
        'is_active',
        'storefront_access_token',
        'storefront_token_id',
        'storefront_token_scope',
        'quick_order_page_id',
        'plan_name',
        'plan_status',
        'plan_ends_at',
    ];

    protected $hidden = [
        'access_token',
        'storefront_access_token',
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
        'is_active' => 'boolean',
        'plan_ends_at' => 'datetime',
    ];

    public function isTokenExpired(): bool
    {
        if (!$this->token_expires_at) {
            return true;
        }

        return $this->token_expires_at->isPast();
    }

    /**
     * Check if token is expiring soon (within 1 hour)
     */
    public function isTokenExpiringSoon(): bool
    {
        if (!$this->token_expires_at) {
            return true;
        }

        return $this->token_expires_at->subHour()->isPast();
    }

    /**
     * Refresh the access token
     *
     * @return bool
     * @throws \Exception
     */
    public function refreshAccessToken(): bool
    {
        try {
            $appKey = config('shopline.app_key');
            $appSecret = config('shopline.app_secret');
            $timestamp = now()->timestamp * 1000;

            // Build request signature
            $requestBody = json_encode([]);
            $sign = hash_hmac('sha256', $requestBody . $timestamp, $appSecret);

            Log::info('Refreshing access token', [
                'handle' => $this->handle,
                'current_expiry' => $this->token_expires_at
            ]);

            // Make refresh request
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'appkey' => $appKey,
                'timestamp' => (string)$timestamp,
                'sign' => $sign,
            ])->post("https://{$this->handle}.myshopline.com/admin/oauth/token/refresh");

            if ($response->failed()) {
                Log::error('Token refresh failed', [
                    'handle' => $this->handle,
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                throw new \Exception('Failed to refresh access token: ' . $response->body());
            }

            $responseData = $response->json();

            // Update token
            if (isset($responseData['data']['accessToken'])) {
                $this->access_token = $responseData['data']['accessToken'];
                $this->token_expires_at = now()->addHours(config('shopline.token_expiry_hours'));
                $this->save();

                Log::info('Access token refreshed successfully', [
                    'handle' => $this->handle,
                    'new_expiry' => $this->token_expires_at
                ]);

                return true;
            }

            throw new \Exception('Invalid token refresh response format: ' . json_encode($responseData));
        } catch (\Exception $e) {
            Log::error('Token refresh exception', [
                'handle' => $this->handle,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Refresh token if it's expiring soon
     *
     * @return bool
     */
    public function refreshTokenIfNeeded(): bool
    {
        if ($this->isTokenExpiringSoon()) {
            try {
                return $this->refreshAccessToken();
            } catch (\Exception $e) {
                // Log but don't throw - allow request to continue
                Log::warning('Automatic token refresh failed', [
                    'handle' => $this->handle,
                    'error' => $e->getMessage()
                ]);
                return false;
            }
        }

        return true;
    }

}

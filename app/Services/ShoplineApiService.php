<?php

namespace App\Services;

use App\Models\Shop;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShoplineApiService
{
    protected Shop $shop;
    protected string $apiVersion;

    public function __construct(Shop $shop)
    {
        $this->shop = $shop;
        $this->apiVersion = config('shopline.api_version', 'v20251201');
    }

    /**
     * Example: Get products from store (paginated)
     *
     * Uncomment and modify as needed for your app:
     *
     * public function getProducts(int $limit = 50, ?string $pageInfo = null): array
     * {
     *     $this->shop->refreshTokenIfNeeded();
     *
     *     $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/products/products.json";
     *
     *     $params = ['limit' => $limit];
     *     if ($pageInfo) {
     *         $params['page_info'] = $pageInfo;
     *     }
     *
     *     $response = $this->makeRequest('GET', $url, $params);
     *
     *     return [
     *         'products' => $response['products'] ?? [],
     *         'page_info' => $response['page_info'] ?? null,
     *     ];
     * }
     */

    /**
     * Example: Get single product by ID
     *
     * public function getProduct(string|int $productId): ?array
     * {
     *     $this->shop->refreshTokenIfNeeded();
     *
     *     $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/products/{$productId}.json";
     *
     *     $response = $this->makeRequest('GET', $url);
     *     return $response['product'] ?? null;
     * }
     */

    /**
     * Example: Create product in store
     *
     * public function createProduct(array $productData): ?array
     * {
     *     $this->shop->refreshTokenIfNeeded();
     *
     *     $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/products/products.json";
     *
     *     $response = $this->makeRequest('POST', $url, [], ['product' => $productData]);
     *     return $response['product'] ?? null;
     * }
     */

    /**
     * Example: Update product in store
     *
     * public function updateProduct(string|int $productId, array $productData): ?array
     * {
     *     $this->shop->refreshTokenIfNeeded();
     *
     *     $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/products/{$productId}.json";
     *
     *     $response = $this->makeRequest('PUT', $url, [], ['product' => $productData]);
     *     return $response['product'] ?? null;
     * }
     */

    /**
     * Example: Delete product from store
     *
     * public function deleteProduct(string|int $productId): bool
     * {
     *     $this->shop->refreshTokenIfNeeded();
     *
     *     $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/products/{$productId}.json";
     *
     *     $this->makeRequest('DELETE', $url);
     *     return true;
     * }
     */

    /**
     * List all webhooks for the shop
     */
    public function listWebhooks(): array
    {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/webhooks.json";

        try {
            $response = $this->makeRequest('GET', $url);
            return $response;
        } catch (\Exception $e) {
            Log::error('Failed to list webhooks', [
                'shop_handle' => $this->shop->handle,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Create a new webhook
     */
    public function createWebhook(string $topic, string $address): array
    {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/webhooks.json";

        try {
            $response = $this->makeRequest('POST', $url, [], [
                'webhook' => [
                    'address' => $address,
                    'api_version' => $this->apiVersion,
                    'topic' => $topic,
                ],
            ]);

            Log::info('Webhook created successfully', [
                'shop_handle' => $this->shop->handle,
                'topic' => $topic,
                'webhook_id' => $response['webhook']['id'] ?? null
            ]);

            return $response;
        } catch (\Exception $e) {
            Log::error('Failed to create webhook', [
                'shop_handle' => $this->shop->handle,
                'topic' => $topic,
                'address' => $address,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Delete a webhook by ID
     */
    public function deleteWebhook(string $webhookId): bool
    {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/webhooks/{$webhookId}.json";

        try {
            $this->makeRequest('DELETE', $url);

            Log::info('Webhook deleted successfully', [
                'shop_handle' => $this->shop->handle,
                'webhook_id' => $webhookId
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to delete webhook', [
                'shop_handle' => $this->shop->handle,
                'webhook_id' => $webhookId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Find a webhook by topic and address
     */
    public function findWebhook(string $topic, string $address): ?array
    {
        try {
            $webhooks = $this->listWebhooks();

            foreach ($webhooks['webhooks'] ?? [] as $webhook) {
                if ($webhook['topic'] === $topic && $webhook['address'] === $address) {
                    return $webhook;
                }
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Failed to find webhook', [
                'shop_handle' => $this->shop->handle,
                'topic' => $topic,
                'address' => $address,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Make HTTP request with rate limiting and retry logic
     */
    protected function makeRequest(string $method, string $url, array $params = [], array $body = [], int $attempt = 1): array
    {
        $maxAttempts = 3;

        try {
            $request = Http::withHeaders([
                'Content-Type' => 'application/json; charset=utf-8',
                'Authorization' => "Bearer {$this->shop->access_token}",
            ]);

            // Add query params for GET requests
            if (!empty($params)) {
                $url .= '?' . http_build_query($params);
            }

            // Make request based on method
            $response = match ($method) {
                'GET' => $request->get($url),
                'POST' => $request->post($url, $body),
                'PUT' => $request->put($url, $body),
                'DELETE' => $request->delete($url),
                default => throw new \Exception("Unsupported HTTP method: {$method}"),
            };

            // Handle rate limiting (429)
            if ($response->status() === 429 && $attempt < $maxAttempts) {
                $delay = pow(2, $attempt) * 1000000; // Exponential backoff: 2s, 4s, 8s
                Log::warning('Rate limit hit, retrying', [
                    'shop_handle' => $this->shop->handle,
                    'attempt' => $attempt,
                    'delay_seconds' => $delay / 1000000
                ]);
                usleep($delay);
                return $this->makeRequest($method, $url, $params, $body, $attempt + 1);
            }

            // Check for errors
            if ($response->failed()) {
                throw new \Exception("API request failed: {$response->status()} - {$response->body()}");
            }

            // Rate limiting delay (4 requests/second = 250ms between requests)
            usleep(250000);

            return $response->json() ?? [];

        } catch (\Exception $e) {
            Log::error('API request exception', [
                'shop_handle' => $this->shop->handle,
                'method' => $method,
                'url' => $url,
                'attempt' => $attempt,
                'error' => $e->getMessage()
            ]);

            // Retry on network errors
            if ($attempt < $maxAttempts && str_contains($e->getMessage(), 'timeout')) {
                usleep(pow(2, $attempt) * 1000000);
                return $this->makeRequest($method, $url, $params, $body, $attempt + 1);
            }

            throw $e;
        }
    }
}

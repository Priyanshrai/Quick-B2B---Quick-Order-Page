<?php

namespace App\Services;

use App\Models\Shop;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Exceptions\ShoplineApiException;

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
     * Get the API version
     */
    public function getApiVersion(): string
    {
        return $this->apiVersion;
    }

    /**
     * List orders (paginated via page_info cursor)
     */
    public function listOrders(int $limit = 50, ?string $pageInfo = null, array $filters = []): array
    {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/orders.json";

        $params = array_merge(['limit' => $limit], $filters);
        if ($pageInfo) {
            $params['page_info'] = $pageInfo;
        }

        $response = $this->makeRequest('GET', $url, $params);
        return $response;
    }

    /**
     * Get a single order by ID
     */
    public function getOrder(string $orderId): ?array
    {
        $this->shop->refreshTokenIfNeeded();
        // Use list endpoint with ids filter per docs
        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/orders.json";
        $response = $this->makeRequest('GET', $url, ['ids' => $orderId, 'status' => 'any', 'limit' => 1]);
        $orders = $response['orders'] ?? [];
        return $orders[0] ?? null;
    }

    /**
     * Cancel an order by ID
     */
    public function cancelOrder(string $orderId, array $payload = []): array
    {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/orders/{$orderId}/cancel.json";
        return $this->makeRequest('POST', $url, [], $payload);
    }

    /**
     * Create a refund for an order
     */
    public function createRefund(string $orderId, array $payload = []): array
    {
        $this->shop->refreshTokenIfNeeded();
        // Prefer documented endpoint per local docs: /order/refund.json
        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/order/refund.json";
        // Ensure order_id is set in payload for this endpoint
        if (!isset($payload['order_id'])) {
            $payload['order_id'] = $orderId;
        }
        return $this->makeRequest('POST', $url, [], $payload);
    }

    /**
     * Script tag management
     */
    public function createScriptTag(string $src, array $attributes = []): array
    {
        $this->shop->refreshTokenIfNeeded();
        $cfg = config('shopline.script_tags');
        $createPath = $cfg['endpoints']['create'] ?? '/admin/openapi/{version}/script_tags.json';
        $payloadRoot = $cfg['payload_root'] ?? 'script_tag';

        $path = str_replace('{version}', $this->apiVersion, $createPath);
        $url = "https://{$this->shop->handle}.myshopline.com" . $path;

        $body = [
            $payloadRoot => array_merge([
                'src' => $src,
            ], $attributes)
        ];
        return $this->makeRequest('POST', $url, [], $body);
    }

    public function deleteScriptTag(string $scriptTagId): bool
    {
        $this->shop->refreshTokenIfNeeded();
        $cfg = config('shopline.script_tags');
        $deletePath = $cfg['endpoints']['delete'] ?? '/admin/openapi/{version}/script_tags/{id}.json';
        $path = str_replace(['{version}', '{id}'], [$this->apiVersion, $scriptTagId], $deletePath);
        $url = "https://{$this->shop->handle}.myshopline.com" . $path;

        $this->makeRequest('DELETE', $url);
        return true;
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
    public function makeRequest(string $method, string $url, array $params = [], array $body = [], int $attempt = 1): array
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
                throw new ShoplineApiException($response->status(), $response->body(), "API request failed: {$response->status()} - {$response->body()}");
            }

            // Rate limiting delay (4 requests/second = 250ms between requests)
            usleep(250000);

            return $response->json() ?? [];

        } catch (\Exception $e) {
            // Downgrade log level for expected 422 on already-cancelled orders
            $logAsInfo = false;
            if ($e instanceof ShoplineApiException) {
                $status = $e->status ?? null;
                $msg = strtolower(($e->getMessage() ?? '') . ' ' . ($e->responseBody ?? ''));
                if ($status === 422 && str_contains($url, '/orders/') && str_contains($url, '/cancel.json') &&
                    (str_contains($msg, 'has been cancelled') || str_contains($msg, 'not allow cancelled'))) {
                    $logAsInfo = true;
                }
            }
            $context = [
                'shop_handle' => $this->shop->handle,
                'method' => $method,
                'url' => $url,
                'attempt' => $attempt,
                'error' => $e->getMessage()
            ];
            if ($logAsInfo) {
                Log::info('API request exception (expected already-cancelled)', $context);
            } else {
                Log::error('API request exception', $context);
            }

            // Retry on network errors
            if ($attempt < $maxAttempts && str_contains($e->getMessage(), 'timeout')) {
                usleep(pow(2, $attempt) * 1000000);
                return $this->makeRequest($method, $url, $params, $body, $attempt + 1);
            }

            throw $e;
        }
    }

    /**
     * GraphQL Admin API request helper
     */
    public function graphql(string $query, array $variables = [], int $attempt = 1): array
    {
        $this->shop->refreshTokenIfNeeded();
        $maxAttempts = 3;
        $url = "https://{$this->shop->handle}.myshopline.com/admin/graph/{$this->apiVersion}/graphql.json";
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json; charset=utf-8',
                'Authorization' => "Bearer {$this->shop->access_token}",
            ])->post($url, [
                'query' => $query,
                'variables' => $variables,
            ]);

            if ($response->status() === 429 && $attempt < $maxAttempts) {
                usleep(pow(2, $attempt) * 1000000);
                return $this->graphql($query, $variables, $attempt + 1);
            }
            if ($response->failed()) {
                throw new \Exception("GraphQL request failed: {$response->status()} - {$response->body()}");
            }
            usleep(250000);
            return $response->json() ?? [];
        } catch (\Exception $e) {
            Log::error('GraphQL request exception', [
                'shop_handle' => $this->shop->handle,
                'url' => $url,
                'attempt' => $attempt,
                'error' => $e->getMessage(),
            ]);
            if ($attempt < $maxAttempts && str_contains($e->getMessage(), 'timeout')) {
                usleep(pow(2, $attempt) * 1000000);
                return $this->graphql($query, $variables, $attempt + 1);
            }
            throw $e;
        }
    }

    /**
     * Create script tag via GraphQL Admin API
     */
        public function createScriptTagGql(string $src, ?string $displayScope = null): ?array
    {
        $mutation = <<<'GQL'
mutation ScriptTagCreate($input: ScriptTagInput!) {
  scriptTagCreate(input: $input) {
    scriptTag { id src displayScope }
    userErrors { field message }
  }
}
GQL;
                $input = [ 'src' => $src ];
                if ($displayScope) { $input['displayScope'] = $displayScope; }
                $vars = [ 'input' => $input ];
        $result = $this->graphql($mutation, $vars);
        if (!empty($result['errors'])) {
            throw new \Exception('GraphQL errors: ' . json_encode($result['errors']));
        }
        $payload = $result['data']['scriptTagCreate'] ?? null;
        if (!$payload) return null;
        if (!empty($payload['userErrors'])) {
            $msgs = array_map(fn($e) => $e['message'] ?? 'error', $payload['userErrors']);
            throw new \Exception('scriptTagCreate userErrors: ' . implode('; ', $msgs));
        }
        return $payload['scriptTag'] ?? null;
    }

    /**
     * Delete script tag via GraphQL Admin API
     */
        public function deleteScriptTagGql(string $gid): bool
        {
                $mutation = <<<'GQL'
mutation ScriptTagDelete($id: ID!) {
    scriptTagDelete(id: $id) {
        deletedScriptTagId
    }
}
GQL;
                $result = $this->graphql($mutation, ['id' => $gid]);
                if (!empty($result['errors'])) {
                        throw new \Exception('GraphQL errors: ' . json_encode($result['errors']));
                }
                $payload = $result['data']['scriptTagDelete'] ?? null;
                if (!$payload) return false;
                return !empty($payload['deletedScriptTagId']);
        }

    /**
     * Introspect enum values for a given GraphQL enum type
     */
    public function getEnumValues(string $enumName): array
    {
        $query = <<<'GQL'
query EnumValues($name: String!) {
  __type(name: $name) { enumValues { name } }
}
GQL;
        $res = $this->graphql($query, ['name' => $enumName]);
        $values = $res['data']['__type']['enumValues'] ?? [];
        return array_map(fn($v)=>$v['name'] ?? '', $values);
    }
}

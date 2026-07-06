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
     * Get products from store (paginated).
     * Returns ['products' => [...], 'page_info' => '...']
     */
    public function getProducts(int $limit = 50, ?string $pageInfo = null): array
    {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/products/products.json";

        $params = ['limit' => $limit];
        if ($pageInfo) {
            $params['page_info'] = $pageInfo;
        }

        $response = $this->makeRequest('GET', $url, $params);

        return [
            'products'  => $response['products'] ?? [],
            'page_info' => $response['page_info'] ?? null,
        ];
    }

    /**
     * Get single product by ID
     */
    public function getProduct(string|int $productId): ?array
    {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/products/{$productId}.json";

        $response = $this->makeRequest('GET', $url);
        return $response['product'] ?? null;
    }

    // ─── Bulk Operations ────────────────────────────────────────

    /**
     * Create a bulk query task to fetch all products.
     * Returns the task response with id and status.
     */
    public function createBulkProductQuery(): array
    {
        $this->shop->refreshTokenIfNeeded();

        $queryPath = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/products/products.json?limit=50";

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/bulk_operation_run_query.json";

        $response = $this->makeRequest('POST', $url, [], [
            'method'     => 'GET',
            'query_path' => $queryPath,
        ]);

        Log::info('Bulk product query created', [
            'shop_handle' => $this->shop->handle,
            'task_id'     => $response['id'] ?? null,
            'status'      => $response['status'] ?? null,
        ]);

        return $response;
    }

    /**
     * Get the current bulk operation status.
     * Returns ['id' => ..., 'status' => 'COMPLETED'|'RUNNING'|..., 'url' => '...']
     */
    public function getCurrentBulkOperation(): array
    {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/current_bulk_operation.json";

        $response = $this->makeRequest('GET', $url, ['type' => 'QUERY']);

        return $response;
    }

    /**
     * Create a Storefront Access Token for the shop.
     * This token is used by the browser to call Storefront GraphQL APIs
     * (cart, checkout, etc.) directly. It never expires.
     *
     * @return array { access_token, id, access_scope, title, created_at }
     */
    public function createStorefrontToken(): array
    {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/storefront_access_tokens.json";

        try {
            $response = $this->makeRequest('POST', $url, [], [
                'storefront_access_token' => [
                    'title' => 'QuickB2B Storefront',
                ],
            ]);

            $token = $response['storefront_access_token'] ?? [];

            if (empty($token['access_token'])) {
                throw new \Exception('Storefront token creation returned empty token');
            }

            Log::info('Storefront access token created', [
                'shop_handle' => $this->shop->handle,
                'token_id'    => $token['id'] ?? null,
                'scopes'      => $token['access_scope'] ?? null,
            ]);

            return $token;
        } catch (\Exception $e) {
            Log::error('Failed to create storefront token', [
                'shop_handle' => $this->shop->handle,
                'error'       => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Create a draft order for the shop.
     *
     * @param array $lineItems [['variant_id' => '...', 'product_id' => '...', 'quantity' => 5], ...]
     * @param string|null $email Customer email
     * @param string|null $note Order note
     * @return array Draft order response
     */
    public function createDraftOrder(array $lineItems, ?string $email = null, ?string $note = null): array
    {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/orders/draft_orders.json";

        $draftOrder = [
            'line_items'          => $lineItems,
            'calc_sku_stock_mode' => 'real',
            'stock_reserved'      => false,
            'language_info'       => [
                'merchant_language' => strtoupper($this->shop->lang ?? 'EN'),
            ],
        ];

        if ($note) {
            $draftOrder['note'] = $note;
        }

        try {
            $response = $this->makeRequest('POST', $url, [], ['draft_order' => $draftOrder]);

            Log::info('Draft order created', [
                'shop_handle'    => $this->shop->handle,
                'line_count'     => count($lineItems),
                'draft_order_id' => $response['draft_order']['id'] ?? null,
            ]);

            return $response;
        } catch (\Exception $e) {
            Log::error('Failed to create draft order', [
                'shop_handle' => $this->shop->handle,
                'error'       => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Send a draft order invoice email to the customer.
     */
    public function sendDraftOrderInvoice(
        string $draftOrderId,
        string $toEmail,
        ?string $subject = null,
        ?string $customMessage = null
    ): array {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/orders/draft_orders/{$draftOrderId}/send_invoice.json";

        $body = ['to' => $toEmail];
        if ($subject) {
            $body['subject'] = $subject;
        }
        if ($customMessage) {
            $body['custom_message'] = $customMessage;
        }

        try {
            $response = $this->makeRequest('POST', $url, [], $body);

            Log::info('Draft order invoice sent', [
                'shop_handle'    => $this->shop->handle,
                'draft_order_id' => $draftOrderId,
                'to_email'       => $toEmail,
            ]);

            return $response;
        } catch (\Exception $e) {
            Log::error('Failed to send draft order invoice', [
                'shop_handle'    => $this->shop->handle,
                'draft_order_id' => $draftOrderId,
                'error'          => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    // ─── Page Management ─────────────────────────────────────────

    const PAGE_MARKER = 'quickb2b-page';

    /**
     * Create a custom online store page.
     */
    public function createPage(string $title, string $handle, string $bodyHtml, bool $published = true): array
    {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/store/page/customize.json";

        $response = $this->makeRequest('POST', $url, [], [
            'req' => [
                'title'            => $title,
                'handle'           => $handle,
                'body_html'        => $bodyHtml,
                'published_status' => $published,
                'author'           => 'QuickB2B App',
            ],
        ]);

        Log::info('Page created', [
            'shop_handle' => $this->shop->handle,
            'page_title'  => $title,
        ]);

        return $response;
    }

    /**
     * Update a custom page.
     */
    public function updatePage(string $pageId, array $data): array
    {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/store/page/customize.json";

        $req = array_merge(['page_id' => $pageId, 'updater' => 'QuickB2B'], $data);

        return $this->makeRequest('PUT', $url, [], ['req' => $req]);
    }

    /**
     * Delete a custom page.
     */
    public function deletePage(string $pageId): bool
    {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/store/page/customize.json";

        $response = $this->makeRequest('DELETE', $url, [], [
            'req' => [
                'page_id'  => $pageId,
                'operator' => 'QuickB2B',
            ],
        ]);

        Log::info('Page deleted', [
            'shop_handle' => $this->shop->handle,
            'page_id'     => $pageId,
        ]);

        return $response['data'] ?? false;
    }

    /**
     * List all custom pages.
     */
    public function listPages(): array
    {
        $this->shop->refreshTokenIfNeeded();

        $url = "https://{$this->shop->handle}.myshopline.com/admin/openapi/{$this->apiVersion}/store/page/customize/list.json";

        $response = $this->makeRequest('POST', $url, [], [
            'req' => [
                'page_size' => 50,
                'page_num'  => 1,
            ],
        ]);

        // Try multiple response paths
        $pages = $response['data']['pages'] ?? $response['data']['list'] ?? $response['pages'] ?? $response['data'] ?? [];

        if (isset($pages['list'])) {
            $pages = $pages['list'];
        }

        Log::info('List pages response', [
            'shop_handle' => $this->shop->handle,
            'keys'        => array_keys($response),
            'page_count'  => is_array($pages) ? count($pages) : 'not_array',
        ]);

        return is_array($pages) ? $pages : [];
    }

    /**
     * Find our Quick Order page by marker in body_html.
     */
    public function findQuickOrderPage(): ?array
    {
        $pages = $this->listPages();

        foreach ($pages as $page) {
            if (str_contains($page['body_html'] ?? '', self::PAGE_MARKER)) {
                return $page;
            }
        }

        return null;
    }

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
                'DELETE' => $request->send('DELETE', $url, ['json' => $body]),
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

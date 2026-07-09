<?php

namespace App\Services;

class WebhookService
{
    /**
     * Get webhooks that should be registered for the app
     * Add your custom webhook topics here as needed
     */
    public static function getWebhooks(): array
    {
        $baseUrl = config('app.url');

        $webhooks = [
            // Always listen to lifecycle
            'apps/installed_uninstalled' => "{$baseUrl}/api/webhooks/app/lifecycle",
        ];

        // Billing topics (optional)
        if (config('shopline.enable_billing')) {
            $webhooks['appsubscription/create'] = "{$baseUrl}/api/webhooks/app/lifecycle";
            $webhooks['appsubscription/expiration'] = "{$baseUrl}/api/webhooks/app/lifecycle";
            $webhooks['appsubscription/paid'] = "{$baseUrl}/api/webhooks/app/lifecycle";
        }

        // GDPR topics (optional)
        if (config('shopline.enable_gdpr')) {
            $webhooks['customers/redact'] = route('webhook.gdpr.customer', [], true);
            $webhooks['merchants/redact'] = route('webhook.gdpr.shop', [], true);
        }

        // Order/refund topics for cancellation tracking
        $webhooks['orders/cancelled'] = "{$baseUrl}/api/webhooks/orders/cancelled";
        $webhooks['refunds/create'] = "{$baseUrl}/api/webhooks/refunds/create";

        return $webhooks;
    }
}

<?php

return [
    'app_key' => env('SHOPLINE_APP_KEY'),
    'app_secret' => env('SHOPLINE_APP_SECRET'),
    'api_version' => env('SHOPLINE_API_VERSION', 'v20251201'),
    'scopes' => env('SHOPLINE_SCOPES', 'read_products,write_products,read_orders,write_orders,read_script_tags,write_script_tags'),
    'token_expiry_hours' => 10,
    // Feature toggles
    'enable_billing' => env('SHOPLINE_ENABLE_BILLING', false),
    'subscription_required' => env('SHOPLINE_SUBSCRIPTION_REQUIRED', true),
    'enable_gdpr' => env('SHOPLINE_ENABLE_GDPR', false),
    // Optional: skip webhook verification in local
    'skip_webhook_verification' => env('SHOPLINE_SKIP_WEBHOOK_VERIFICATION', false),
    // Billing config
    'package_key'   => env('SHOPLINE_PACKAGE_KEY', env('SHOPLINE_APP_KEY')),
    'spu_key'       => env('SHOPLINE_SPU_KEY'),
    'partner_token' => env('SHOPLINE_PARTNER_TOKEN'),
    'billing_allowed_statuses' => env('SHOPLINE_BILLING_ALLOWED_STATUSES', 'active,grace'),

    // Script tag management (configurable endpoints for compatibility across API versions)
    'script_tags' => [
        'enabled' => env('SHOPLINE_SCRIPT_TAGS_ENABLED', true),
        // Endpoints accept {version} placeholder
        'endpoints' => [
            'create' => env('SHOPLINE_SCRIPT_TAG_CREATE', '/admin/openapi/{version}/script_tags.json'),
            'delete' => env('SHOPLINE_SCRIPT_TAG_DELETE', '/admin/openapi/{version}/script_tags/{id}.json'),
        ],
        // Root key for payload (e.g., 'script_tag' for Shopify-like, or 'data' for other formats)
        'payload_root' => env('SHOPLINE_SCRIPT_TAG_PAYLOAD_ROOT', 'script_tag'),
        'display_scope' => env('SHOPLINE_SCRIPT_TAG_SCOPE', null),
    ],
];

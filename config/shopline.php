<?php

return [
    'app_key' => env('SHOPLINE_APP_KEY'),
    'app_secret' => env('SHOPLINE_APP_SECRET'),
    'api_version' => env('SHOPLINE_API_VERSION', 'v20251201'),
    'scopes' => env('SHOPLINE_SCOPES', 'read_products,write_products,read_orders,write_orders'),
    'token_expiry_hours' => 10,
    // Feature toggles
    'enable_billing' => env('SHOPLINE_ENABLE_BILLING', false),
    'subscription_required' => env('SHOPLINE_SUBSCRIPTION_REQUIRED', true),
    'enable_gdpr' => env('SHOPLINE_ENABLE_GDPR', false),
    // Optional: skip webhook verification in local
    'skip_webhook_verification' => env('SHOPLINE_SKIP_WEBHOOK_VERIFICATION', false),
    // Billing config
    'package_key' => env('SHOPLINE_PACKAGE_KEY', env('SHOPLINE_APP_KEY')),
    'spu_key'       => env('SHOPLINE_SPU_KEY'),
    'partner_token' => env('SHOPLINE_PARTNER_TOKEN'),
    'billing_allowed_statuses' => env('SHOPLINE_BILLING_ALLOWED_STATUSES', 'active,grace'),
];

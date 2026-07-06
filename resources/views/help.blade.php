@extends('layouts.app')

@section('title', 'Help & Documentation')

@section('content')

{{-- Page Header --}}
<div class="sl-page-header">
    <h2>Help & Documentation</h2>
    <p>Learn how to use Quick B2B — Bulk Order for your SHOPLINE store.</p>
</div>

<div style="margin-top:20px">

    {{-- Getting Started --}}
    <div class="sl-card" style="margin-bottom:16px">
        <div class="sl-card-header">
            <i class="bi bi-rocket-takeoff"></i> Getting Started
        </div>
        <div class="sl-card-body">
            <div class="sl-info-block" style="margin-bottom:16px">
                <i class="bi bi-check-circle-fill"></i>
                <strong>App Successfully Installed</strong> — Your Quick B2B app is ready to use. You can now build your custom bulk ordering features on top of this foundation.
            </div>
            <p>This app includes OAuth authentication, webhook management, token refresh, and multi-tenant support for SHOPLINE stores.</p>
        </div>
    </div>

    {{-- Features --}}
    <div class="sl-card" style="margin-bottom:16px">
        <div class="sl-card-header">
            <i class="bi bi-grid"></i> Available Features
        </div>
        <div class="sl-card-body">
            <div class="sl-row">
                <div class="sl-col-6">
                    <div class="sl-stat">
                        <div class="sl-stat-label"><i class="bi bi-shield-check"></i> OAuth Authentication</div>
                        <p style="margin:4px 0 0 0;font-size:13px;color:var(--sl-text-secondary)">Secure shop authentication with automatic token refresh.</p>
                    </div>
                </div>
                <div class="sl-col-6">
                    <div class="sl-stat">
                        <div class="sl-stat-label"><i class="bi bi-webhook"></i> Webhook Management</div>
                        <p style="margin:4px 0 0 0;font-size:13px;color:var(--sl-text-secondary)">Install/uninstall lifecycle webhooks with automatic cleanup.</p>
                    </div>
                </div>
                <div class="sl-col-6">
                    <div class="sl-stat">
                        <div class="sl-stat-label"><i class="bi bi-building"></i> Multi-Tenant Support</div>
                        <p style="margin:4px 0 0 0;font-size:13px;color:var(--sl-text-secondary)">Handle multiple shops with isolated data and sessions.</p>
                    </div>
                </div>
                <div class="sl-col-6">
                    <div class="sl-stat">
                        <div class="sl-stat-label"><i class="bi bi-arrow-repeat"></i> API Client</div>
                        <p style="margin:4px 0 0 0;font-size:13px;color:var(--sl-text-secondary)">Ready-to-use SHOPLINE API service with rate limiting and retry logic.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Need Help --}}
    <div class="sl-card">
        <div class="sl-card-header">
            <i class="bi bi-chat-dots"></i> Need Help?
        </div>
        <div class="sl-card-body">
            <p style="margin-bottom:12px">For questions or support, please contact your development team or refer to the SHOPLINE API documentation.</p>
            <a href="https://developers.shopline.com" target="_blank" class="sl-btn sl-btn-primary sl-btn-sm">
                <i class="bi bi-box-arrow-up-right"></i> SHOPLINE API Docs
            </a>
        </div>
    </div>

</div>

@endsection

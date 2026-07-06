@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- Page Header --}}
<div class="sl-page-header">
    <h2>Dashboard</h2>
    <p>QuickB2B — Bulk Order Made Simple</p>
</div>

@if(isset($shop))
@php $pageId = $shop->quick_order_page_id ?? null; @endphp

{{-- ── Quick Order Page Card ── --}}
<div class="sl-card" style="margin-top:20px">
    <div class="sl-card-header">
        <i class="bi bi-file-earmark-text"></i> Quick Order Page
    </div>
    <div class="sl-card-body">
        @if ($pageId)
            {{-- Page exists --}}
            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px">
                <span class="sl-badge sl-badge-success" style="font-size:13px;padding:5px 14px">Live</span>
                <span style="font-weight:700;font-size:16px">Quick Order</span>
                <span class="sl-badge sl-badge-info">Published</span>
            </div>

            <div class="sl-form-group">
                <a href="https://{{ $shop->handle }}.myshopline.com/pages/quick-order" target="_blank" rel="noopener" class="sl-link" style="font-size:14px">
                    <i class="bi bi-box-arrow-up-right"></i> https://{{ $shop->handle }}.myshopline.com/pages/quick-order
                </a>
            </div>

            <div class="sl-info-block" style="margin-bottom:14px">
                <i class="bi bi-info-circle"></i> Add this page to your store navigation via <strong>Online Store → Navigation</strong> for easy customer access.
            </div>

            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <form method="POST" action="{{ shop_route('page.sync') }}">
                    @csrf
                    <button type="submit" class="sl-btn sl-btn-secondary sl-btn-sm">
                        <i class="bi bi-arrow-repeat"></i> Refresh
                    </button>
                </form>
                <form method="POST" action="{{ shop_route('page.delete') }}"
                      onsubmit="return confirm('Delete the Quick Order page from your store? This cannot be undone.')">
                    @csrf
                    <button type="submit" class="sl-btn sl-btn-danger sl-btn-sm">
                        <i class="bi bi-trash"></i> Delete Page
                    </button>
                </form>
            </div>
        @else
            {{-- No page yet --}}
            <div style="margin-bottom:14px">
                <span class="sl-badge sl-badge-neutral" style="font-size:13px;padding:5px 14px">No Page Yet</span>
            </div>
            <p style="color:var(--sl-text-secondary);margin-bottom:14px">Create a Quick Order page to let wholesale customers place bulk orders instantly.</p>
            <form method="POST" action="{{ shop_route('page.create') }}">
                @csrf
                <button type="submit" class="sl-btn sl-btn-primary">
                    <i class="bi bi-plus-lg"></i> Create Page
                </button>
            </form>
        @endif
    </div>
</div>

{{-- ⚠️ Uninstall Warning --}}
@if($pageId)
<div class="sl-alert sl-alert-warning" style="margin-top:16px">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <div><strong>Before uninstalling this app:</strong> Use the <strong>Delete Page</strong> button above to remove the Quick Order page from your store. Uninstalling the app will NOT automatically remove it.</div>
</div>
@endif

{{-- ── Store & System Info ── --}}
<div class="sl-row" style="margin-top:16px">
    <div class="sl-col-6">
        <div class="sl-card">
            <div class="sl-card-header">
                <i class="bi bi-shop"></i> Store Info
            </div>
            <div class="sl-card-body">
                <div class="sl-form-group">
                    <span class="sl-label">Store Name</span>
                    <p style="margin:0;font-weight:600">{{ $shop->shop_name }}</p>
                </div>
                <div class="sl-form-group">
                    <span class="sl-label">Handle</span>
                    <p style="margin:0;font-size:13px">{{ $shop->handle }}.myshopline.com</p>
                </div>
                <div class="sl-form-group">
                    <span class="sl-label">Plan</span>
                    <span class="sl-badge sl-badge-info">{{ $shop->plan_status ?? 'none' }}</span>
                </div>
                <a href="{{ shop_route('billing.manage') }}" class="sl-btn sl-btn-secondary sl-btn-sm" target="_top" rel="noopener">Manage Subscription</a>
            </div>
        </div>
    </div>

    <div class="sl-col-6">
        <div class="sl-card">
            <div class="sl-card-header">
                <i class="bi bi-gear"></i> System Status
            </div>
            <div class="sl-card-body">
                <div class="sl-form-group">
                    <span class="sl-label">Token Expires</span>
                    <p style="margin:0;font-size:12px;font-family:var(--sl-font-mono)">{{ optional($shop->token_expires_at)->toDateTimeString() ?? 'N/A' }}</p>
                </div>
                <div class="sl-form-group">
                    <span class="sl-label">Storefront Token</span>
                    <span class="sl-badge {{ $shop->storefront_access_token ? 'sl-badge-success' : 'sl-badge-warning' }}">
                        {{ $shop->storefront_access_token ? 'Active' : 'Pending' }}
                    </span>
                </div>
                <div class="sl-form-group">
                    <span class="sl-label">API Scopes</span>
                    <p style="margin:0;font-size:12px;word-break:break-all">{{ $shop->scopes }}</p>
                </div>
                <a href="{{ shop_route('help') }}" class="sl-btn sl-btn-secondary sl-btn-sm">
                    <i class="bi bi-question-circle"></i> Help & Docs
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ── What QuickB2B Does ── --}}
<div class="sl-card" style="margin-top:20px">
    <div class="sl-card-header">
        <i class="bi bi-lightning-charge-fill"></i> What QuickB2B Does
    </div>
    <div class="sl-card-body">
        <p style="color:var(--sl-text-secondary);margin-bottom:16px">
            A <strong>spreadsheet-like ordering experience</strong> for wholesale &amp; B2B customers. Type quantities, upload CSV, create draft orders — all in one place.
        </p>
        <div class="sl-row">
            <div class="sl-col-4">
                <div class="sl-stat">
                    <div class="sl-stat-label"><i class="bi bi-table"></i> Smart Bulk Order Table</div>
                    <p style="margin:6px 0 0 0;font-size:13px;color:var(--sl-text-secondary)">Search by name, SKU or tag. Browse by collection. Paginated for large catalogs.</p>
                </div>
            </div>
            <div class="sl-col-4">
                <div class="sl-stat">
                    <div class="sl-stat-label"><i class="bi bi-upload"></i> CSV Upload &amp; Draft Orders</div>
                    <p style="margin:6px 0 0 0;font-size:13px;color:var(--sl-text-secondary)">Upload CSV files to bulk-add products. Create draft orders with invoice emails.</p>
                </div>
            </div>
            <div class="sl-col-4">
                <div class="sl-stat">
                    <div class="sl-stat-label"><i class="bi bi-sliders"></i> Flexible Settings</div>
                    <p style="margin:6px 0 0 0;font-size:13px;color:var(--sl-text-secondary)">Hide out-of-stock, control quantities, toggle columns, show images — all configurable.</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Need Help? ── --}}
<div class="sl-card" style="margin-top:20px">
    <div class="sl-card-header">
        <i class="bi bi-envelope"></i> Need Help or Have Feedback?
    </div>
    <div class="sl-card-body">
        <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
            <div style="flex:1;min-width:200px">
                <p style="margin:0 0 6px 0;font-size:14px">Questions, feature ideas, or something not working? We're all ears!</p>
                <p style="margin:0;font-weight:600;font-size:14px">
                    <i class="bi bi-envelope-fill"></i> pixiestoresupport@gmail.com
                </p>
            </div>
            <span class="sl-badge sl-badge-success" style="font-size:12px;padding:6px 14px">Fast Response</span>
        </div>
    </div>
</div>

@else
<div class="sl-empty-state" style="margin-top:20px">
    <i class="bi bi-exclamation-circle"></i>
    <h4>No Shop Detected</h4>
    <p>Open the app from your SHOPLINE admin or provide the handle parameter.</p>
    <a href="{{ route('home') }}" class="sl-btn sl-btn-primary" style="margin-top:12px">Back to Home</a>
</div>
@endif

@endsection

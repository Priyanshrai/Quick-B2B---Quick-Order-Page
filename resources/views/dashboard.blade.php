@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- Page Header --}}
<div class="sl-page-header">
    <h2>Dashboard</h2>
    <p>QuickB2B — Bulk Order Made Simple</p>
</div>

@if(isset($shop))
<div class="sl-row" style="margin-top:20px">

    {{-- Store Card --}}
    <div class="sl-col-4">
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
                    <p style="margin:0">{{ $shop->handle }}.myshopline.com</p>
                </div>
                <div class="sl-form-group">
                    <span class="sl-label">Plan</span>
                    <span class="sl-badge sl-badge-info">{{ $shop->plan_status ?? 'none' }}</span>
                </div>
                <a href="{{ shop_route('billing.manage') }}" class="sl-btn sl-btn-secondary sl-btn-sm" target="_top" rel="noopener">Manage Subscription</a>
            </div>
        </div>
    </div>

    {{-- Quick Order Page Card --}}
    <div class="sl-col-4">
        <div class="sl-card">
            <div class="sl-card-header">
                <i class="bi bi-file-earmark-text"></i> Quick Order Page
            </div>
            <div class="sl-card-body">
                @php $pageId = $shop->quick_order_page_id ?? null; @endphp
                @if ($pageId)
                    <div class="sl-form-group">
                        <span class="sl-badge sl-badge-success">Live</span>
                    </div>
                    <div class="sl-form-group">
                        <a href="https://{{ $shop->handle }}.myshopline.com/pages/quick-order" target="_blank" rel="noopener" class="sl-link">
                            <i class="bi bi-box-arrow-up-right"></i> /pages/quick-order
                        </a>
                    </div>
                    <div class="sl-info-block" style="margin-bottom:12px;font-size:12px">
                        <i class="bi bi-info-circle"></i> Add this page to your store navigation via <strong>Online Store → Navigation</strong>.
                    </div>
                    <div style="display:flex;gap:8px">
                        <form method="POST" action="{{ shop_route('page.sync') }}">
                            @csrf
                            <button type="submit" class="sl-btn sl-btn-secondary sl-btn-sm">
                                <i class="bi bi-arrow-repeat"></i> Sync
                            </button>
                        </form>
                        <form method="POST" action="{{ shop_route('page.delete') }}"
                              onsubmit="return confirm('Delete the Quick Order page from your store? This cannot be undone.')">
                            @csrf
                            <button type="submit" class="sl-btn sl-btn-danger sl-btn-sm">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                @else
                    <p style="color:var(--sl-text-secondary);margin-bottom:12px">Create a Quick Order page on your storefront.</p>
                    <form method="POST" action="{{ shop_route('page.create') }}">
                        @csrf
                        <button type="submit" class="sl-btn sl-btn-primary">
                            <i class="bi bi-plus-lg"></i> Create Page
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- System Card --}}
    <div class="sl-col-4">
        <div class="sl-card">
            <div class="sl-card-header">
                <i class="bi bi-gear"></i> System Status
            </div>
            <div class="sl-card-body">
                <div class="sl-form-group">
                    <span class="sl-label">Token Expires</span>
                    <p style="margin:0;font-size:13px;font-family:var(--sl-font-mono)">{{ optional($shop->token_expires_at)->toDateTimeString() ?? 'N/A' }}</p>
                </div>
                <div class="sl-form-group">
                    <span class="sl-label">Storefront Token</span>
                    <span class="sl-badge {{ $shop->storefront_access_token ? 'sl-badge-success' : 'sl-badge-warning' }}">
                        {{ $shop->storefront_access_token ? 'Active' : 'Pending' }}
                    </span>
                </div>
                <div class="sl-form-group">
                    <span class="sl-label">Scopes</span>
                    <p style="margin:0;font-size:12px;word-break:break-all">{{ $shop->scopes }}</p>
                </div>
                <a href="{{ shop_route('help') }}" class="sl-btn sl-btn-secondary sl-btn-sm">
                    <i class="bi bi-question-circle"></i> Help & Docs
                </a>
            </div>
        </div>
    </div>

</div>
@else
<div class="sl-empty-state">
    <i class="bi bi-exclamation-circle"></i>
    <h4>No Shop Detected</h4>
    <p>Open the app from your SHOPLINE admin or provide the handle parameter.</p>
    <a href="{{ route('home') }}" class="sl-btn sl-btn-primary" style="margin-top:12px">Back to Home</a>
</div>
@endif

@endsection

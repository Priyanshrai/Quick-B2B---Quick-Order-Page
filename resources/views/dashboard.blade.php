@extends('layouts.app')

@section('title', 'Dashboard - Shopline App')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="p-4 border-start border-4" style="border-color: var(--accent-neon); background: var(--secondary-dark);">
                <h2 class="mb-2 fw-bold text-uppercase" style="color: var(--accent-neon); letter-spacing: 2px;">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </h2>
                <p class="mb-0" style="color: var(--text-secondary);">
                    QuickB2B — Bulk Order Made Simple
                </p>
            </div>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {!! session('success') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {!! session('error') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(isset($shop))
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-shop"></i> Store</div>
                <div class="card-body">
                    <p class="mb-1"><strong>Name:</strong> {{ $shop->shop_name }}</p>
                    <p class="mb-1"><strong>Handle:</strong> {{ $shop->handle }}</p>
                    <p class="mb-1"><strong>Plan:</strong> <span class="badge bg-info">{{ $shop->plan_status ?? 'none' }}</span></p>
                    <a href="{{ shop_route('billing.manage') }}" class="btn btn-outline-secondary btn-sm mt-2" target="_top" rel="noopener">Manage Subscription</a>
                </div>
            </div>
        </div>

        {{-- Quick Order Page Card --}}
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-file-earmark-text"></i> Quick Order Page</div>
                <div class="card-body">
                    @php $pageId = $shop->quick_order_page_id ?? null; @endphp
                    @if ($pageId)
                        <p class="mb-1"><span class="badge bg-success">Live</span></p>
                        <p class="mb-1" style="font-size:13px; color:#6d7175">
                            <a href="https://{{ $shop->handle }}.myshopline.com/pages/quick-order" target="_blank" rel="noopener">
                                🔗 /pages/quick-order
                            </a>
                        </p>
                        <p class="mb-2 text-warning" style="font-size:12px">
                            ⚠️ Menu link is manual — add via Online Store → Navigation
                        </p>
                        <div class="d-flex gap-2">
                            <form method="POST" action="{{ shop_route('page.sync') }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary btn-sm">🔄 Sync</button>
                            </form>
                            <form method="POST" action="{{ shop_route('page.delete') }}" style="display:inline;"
                                  onsubmit="return confirm('Delete the Quick Order page from your store? This cannot be undone.')">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm">🗑️ Delete</button>
                            </form>
                        </div>
                    @else
                        <p class="mb-3" style="color: var(--text-primary);">Create a Quick Order page on your store.</p>
                        <form method="POST" action="{{ shop_route('page.create') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">
                                🚀 Create Page
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-gear"></i> System</div>
                <div class="card-body">
                    <p class="mb-1"><strong>Token expires at:</strong> {{ optional($shop->token_expires_at)->toDateTimeString() }}</p>
                    <p class="mb-1"><strong>Storefront Token:</strong>
                        <span class="badge {{ $shop->storefront_access_token ? 'bg-success' : 'bg-warning' }}">
                            {{ $shop->storefront_access_token ? 'Active' : 'Pending' }}
                        </span>
                    </p>
                    <p class="mb-1"><strong>Scopes:</strong> <small>{{ $shop->scopes }}</small></p>
                    <a href="{{ shop_route('help') }}" class="btn btn-outline-secondary btn-sm mt-2">
                        <i class="bi bi-question-circle"></i> Help
                    </a>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-exclamation-circle" style="font-size: 3rem; color: var(--text-secondary);"></i>
                    <h4 class="mt-3">No shop detected</h4>
                    <p class="text-muted">Open the app from your SHOPLINE admin or provide the handle parameter.</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">Back to Home</a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

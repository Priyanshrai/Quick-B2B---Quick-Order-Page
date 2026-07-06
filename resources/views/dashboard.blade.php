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
                    Simple, universal scaffold ready for your app features.
                </p>
            </div>
        </div>
    </div>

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
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-rocket"></i> Getting Started</div>
                <div class="card-body">
                    <p class="mb-3" style="color: var(--text-primary);">Add your first feature here.</p>
                    <a href="{{ shop_route('help') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-question-circle"></i> Help
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-gear"></i> System</div>
                <div class="card-body">
                    <p class="mb-1"><strong>Token expires at:</strong> {{ optional($shop->token_expires_at)->toDateTimeString() }}</p>
                    <p class="mb-0"><strong>Scopes:</strong> {{ $shop->scopes }}</p>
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

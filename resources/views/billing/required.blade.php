@extends('layouts.app')

@section('title', 'Subscription Required')

@section('content')

<div class="sl-page-header">
    <h2>Subscription Required</h2>
    <p>Your plan is not active. Please activate or renew your subscription to continue.</p>
</div>

<div style="margin-top:20px">
    <div class="sl-card" style="max-width:600px">
        <div class="sl-card-body">
            <div style="display:flex;gap:10px;margin-bottom:20px">
                <a href="{{ shop_route('billing.manage') }}" class="sl-btn sl-btn-primary" target="_top" rel="noopener">
                    <i class="bi bi-credit-card"></i> Manage Subscription
                </a>
                <a href="{{ shop_route('dashboard') }}" class="sl-btn sl-btn-secondary">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </a>
            </div>

            @if(isset($shop))
                <hr class="sl-divider">
                <div class="sl-form-group">
                    <span class="sl-label">Current Status</span>
                    <span class="sl-badge sl-badge-warning">{{ $shop->plan_status ?? 'none' }}</span>
                </div>
                <div class="sl-form-group">
                    <span class="sl-label">Shop</span>
                    <p style="margin:0">{{ $shop->shop_name }} ({{ $shop->handle }})</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@extends('layouts.app')

@section('title', 'Subscription Required')

@section('content')
@php
    $handle     = $shop?->handle ?? request('handle');
    $packageKey = config('shopline.package_key');
@endphp

<div class="sl-page-header">
    <h2>Subscription Required</h2>
    <p>Your plan is not active. Please activate or renew your subscription to continue.</p>
</div>

<div style="margin-top:20px">
    <div class="sl-card" style="max-width:600px">
        <div class="sl-card-body">

            @if(session('sync_message'))
                <div class="sl-alert sl-alert-warning" style="margin-bottom:16px">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>{{ session('sync_message') }}</div>
                </div>
            @endif

            <div style="display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap">
                {{-- Subscribe / Manage button --}}
                @if($handle && $packageKey)
                    <a href="https://{{ $handle }}.myshopline.com/admin/app-store/package/{{ $packageKey }}"
                       class="sl-btn sl-btn-primary" target="_top" rel="noopener">
                        <i class="bi bi-credit-card"></i> Subscribe Now
                    </a>
                @else
                    <a href="{{ shop_route('billing.manage') }}" class="sl-btn sl-btn-primary" target="_top" rel="noopener">
                        <i class="bi bi-credit-card"></i> Manage Subscription
                    </a>
                @endif

                {{-- Partner API sync — checks Shopline directly for active subscription --}}
                @if($handle)
                    <a href="{{ route('billing.sync', ['handle' => $handle]) }}" class="sl-btn sl-btn-success">
                        <i class="bi bi-check-circle"></i> Click here to activate your access
                    </a>
                @endif

                <a href="{{ route('billing.sync', ['handle' => $handle]) }}" class="sl-btn sl-btn-secondary">
                    <i class="bi bi-arrow-clockwise"></i> Refresh (Check Subscription)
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

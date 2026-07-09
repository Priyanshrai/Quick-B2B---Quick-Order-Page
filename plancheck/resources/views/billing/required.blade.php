@extends('layouts.app')

@section('title', 'Subscription Required')

@section('content')
@php
    $handle     = $shop?->handle ?? request('handle');
    $packageKey = config('shopline.package_key');
@endphp
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h3 class="mb-2">Subscription required</h3>
                    <p class="text-muted">Your plan is not active. Please activate or renew your subscription to continue.</p>

                    @if(session('sync_message'))
                        <div class="alert alert-warning mt-3">
                            {{ session('sync_message') }}
                        </div>
                    @endif

                    <div class="d-flex gap-2 mt-3">
                        {{-- Subscribe button: opens Shopline app store plan page --}}
                        @if($handle && $packageKey)
                            <a href="https://{{ $handle }}.myshopline.com/admin/app-store/package/{{ $packageKey }}"
                               class="btn btn-primary" target="_top" rel="noopener">
                                Subscribe Now
                            </a>
                        @else
                            <a href="{{ shop_route('billing.manage') }}" class="btn btn-primary" target="_top" rel="noopener">
                                Manage Subscription
                            </a>
                        @endif

                        {{-- Manual sync: queries Partner API to activate trial/subscription --}}
                        @if($handle)
                            <a href="{{ route('billing.sync', ['handle' => $handle]) }}"
                               class="btn btn-outline-success">
                                Click here to activate your access
                            </a>
                        @endif

                        <a href="{{ shop_route('dashboard') }}" class="btn btn-outline-secondary">
                            Refresh
                        </a>
                    </div>

                    @if(isset($shop))
                        <div class="mt-4">
                            <p class="small text-muted mb-1"><strong>Current status:</strong> {{ $shop->plan_status ?? 'none' }}</p>
                            <p class="small text-muted mb-0"><strong>Shop:</strong> {{ $shop->shop_name }} ({{ $shop->handle }})</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

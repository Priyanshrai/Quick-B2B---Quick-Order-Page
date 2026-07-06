@extends('layouts.app')

@section('title', 'Subscription Required')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h3 class="mb-2">Subscription required</h3>
                    <p class="text-muted">Your plan is not active. Please activate or renew your subscription to continue.</p>

                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ shop_route('billing.manage') }}" class="btn btn-primary" target="_top" rel="noopener">
                            Manage Subscription
                        </a>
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

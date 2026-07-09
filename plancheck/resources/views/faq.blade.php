@extends('layouts.app')

@section('title', 'FAQ - Magic Order Cancellation')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="p-4 border-start border-4" style="border-color: var(--accent-neon); background: var(--secondary-dark);">
                <h2 class="mb-2 fw-bold text-uppercase" style="color: var(--accent-neon); letter-spacing: 2px;">
                    <i class="bi bi-question-circle"></i> FAQ
                </h2>
                <p class="mb-0" style="color: var(--text-secondary);">
                    Frequently asked questions about Magic Order Cancellation.
                </p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-toggle2-off"></i> How do I temporarily disable the cancellation button?</div>
                <div class="card-body">
                    <p class="mb-0">Control availability on the <a href="{{ shop_route('settings') }}">Settings</a> page by enabling or disabling the feature.</p>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-truck"></i> How does cancellation work on fulfilled or partially fulfilled orders?</div>
                <div class="card-body">
                    <p class="mb-0">Order cancellation is only allowed on unfulfilled orders. For fulfilled or partially fulfilled orders, the app records the customer’s request so you can review and act accordingly.</p>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-slash-circle"></i> Why does the button show "Cancelled" and is not clickable?</div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>Auto-approve may be enabled, so the order was cancelled immediately.</li>
                        <li>The fulfillment status is fulfilled or partially fulfilled (not cancellable).</li>
                        <li>The order was already cancelled previously.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-pen"></i> Can I change the language/text of the button and form?</div>
                <div class="card-body">
                    <p class="mb-0">Yes—use the <a href="{{ shop_route('design') }}">Design</a> page to customize headings, descriptions, button labels, and messages.</p>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-arrow-counterclockwise"></i> Why don’t items restock properly?</div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>When issuing refunds manually in Shopline, select the restock option if you want inventory adjusted.</li>
                        <li>Auto‑refund from this app does not restock items.</li>
                        <li>Fulfilled items may need manual restocking depending on your workflow.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-cash-coin"></i> What if I don’t want to return the full amount?</div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>Use a partial refund in Shopline Admin to exclude items or shipping as needed.</li>
                        <li>Auto‑refund in this app attempts a full refund; partial refund UI is coming soon.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-credit-card-2-front"></i> Does auto‑refund always work?</div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>Auto‑refund depends on your payment gateway. Some test gateways (e.g., Bogus) do not support API refunds.</li>
                        <li>We first attempt a line‑item refund; if the store hits SKU limits we retry an amount‑only refund.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-hourglass-split"></i> How is the cancellation time window enforced?</div>
                <div class="card-body">
                    <p class="mb-0">Set hours in Settings. The button still shows on the order page, but attempts beyond the window are rejected with a clear message.</p>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-layout-sidebar-inset"></i> Where does the button appear?</div>
                <div class="card-body">
                    <p class="mb-0">Only on customer order pages. The script loads site‑wide but the widget renders exclusively when an order page is detected.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

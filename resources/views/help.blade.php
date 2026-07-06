@extends('layouts.app')

@section('title', 'Help & FAQ')

@section('content')

{{-- Page Header --}}
<div class="sl-page-header">
    <h2>Help &amp; FAQ</h2>
    <p>Everything you need to know about Quick B2B for your SHOPLINE store.</p>
</div>

<div style="margin-top:20px">

    {{-- Quick Start Guide --}}
    <div class="sl-card" style="margin-bottom:16px">
        <div class="sl-card-header">
            <i class="bi bi-play-circle"></i> Quick Start
        </div>
        <div class="sl-card-body" style="padding:0">
            <div style="padding:16px 20px;border-bottom:1px solid var(--sl-border-light);display:flex;align-items:flex-start;gap:14px">
                <span class="sl-badge sl-badge-success" style="font-size:13px;padding:5px 12px;flex-shrink:0">1</span>
                <div>
                    <strong>Create Your Page</strong>
                    <p style="margin:4px 0 0 0;font-size:13px;color:var(--sl-text-secondary)">Go to Dashboard and click <strong>"Create Page"</strong>. This adds a Quick Order page to your store.</p>
                </div>
            </div>
            <div style="padding:16px 20px;border-bottom:1px solid var(--sl-border-light);display:flex;align-items:flex-start;gap:14px">
                <span class="sl-badge sl-badge-success" style="font-size:13px;padding:5px 12px;flex-shrink:0">2</span>
                <div>
                    <strong>Configure Settings</strong>
                    <p style="margin:4px 0 0 0;font-size:13px;color:var(--sl-text-secondary)">Visit the Settings page to hide out-of-stock items, set minimum quantities, show product images, and customize table columns.</p>
                </div>
            </div>
            <div style="padding:16px 20px;display:flex;align-items:flex-start;gap:14px">
                <span class="sl-badge sl-badge-success" style="font-size:13px;padding:5px 12px;flex-shrink:0">3</span>
                <div>
                    <strong>Customers Start Ordering</strong>
                    <p style="margin:4px 0 0 0;font-size:13px;color:var(--sl-text-secondary)">Your wholesale customers visit the Quick Order page, type quantities or upload a CSV, and place bulk orders in one click.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- FAQ --}}
    <div class="sl-card">
        <div class="sl-card-header">
            <i class="bi bi-question-circle"></i> Frequently Asked Questions
        </div>
        <div class="sl-card-body">
            <div style="display:flex;flex-direction:column;gap:20px">

                <div>
                    <h4 style="margin:0 0 6px 0;font-size:14px;font-weight:700">How does CSV upload work?</h4>
                    <p style="margin:0;font-size:13px;color:var(--sl-text-secondary)">Download the sample CSV from the Quick Order page. Fill in the SKU, product name, or ID in column 1, optionally add quantity in column 3, and tags in column 4. Upload the file — products are matched automatically.</p>
                </div>

                <div>
                    <h4 style="margin:0 0 6px 0;font-size:14px;font-weight:700">What is a Draft Order and how is it different?</h4>
                    <p style="margin:0;font-size:13px;color:var(--sl-text-secondary)">Draft Orders are created in your SHOPLINE admin. They let you send an invoice email to the customer. Unlike "Add to Cart," draft orders bypass the cart entirely — perfect for B2B wholesale.</p>
                </div>

                <div>
                    <h4 style="margin:0 0 6px 0;font-size:14px;font-weight:700">Why are product images not showing?</h4>
                    <p style="margin:0;font-size:13px;color:var(--sl-text-secondary)">Go to <strong>Settings → Show product images → Save</strong>. Images will appear on the Quick Order page after saving and refreshing.</p>
                </div>

                <div>
                    <h4 style="margin:0 0 6px 0;font-size:14px;font-weight:700">How do I hide out-of-stock products?</h4>
                    <p style="margin:0;font-size:13px;color:var(--sl-text-secondary)">By default, out-of-stock products are hidden. You can change this in <strong>Settings → Hide out-of-stock products</strong> — uncheck to show all products including sold-out items.</p>
                </div>

                <div>
                    <h4 style="margin:0 0 6px 0;font-size:14px;font-weight:700">How do min/max quantities work?</h4>
                    <p style="margin:0;font-size:13px;color:var(--sl-text-secondary)">Set a global minimum and maximum quantity per product in Settings. Customers cannot order less than the minimum or more than the maximum — this is enforced both on the page and on the server.</p>
                </div>

                <div>
                    <h4 style="margin:0 0 6px 0;font-size:14px;font-weight:700">Are prices shown in my store currency?</h4>
                    <p style="margin:0;font-size:13px;color:var(--sl-text-secondary)">Yes! QuickB2B automatically detects your store's currency and displays prices accordingly.</p>
                </div>

                <div>
                    <h4 style="margin:0 0 6px 0;font-size:14px;font-weight:700">How do I remove the Quick Order page from my store?</h4>
                    <p style="margin:0;font-size:13px;color:var(--sl-text-secondary)">Go to <strong>Dashboard → Delete Page</strong>. This removes the page from your store. Note: also remove it from your navigation menu via <strong>Online Store → Navigation</strong>.</p>
                </div>

                <div>
                    <h4 style="margin:0 0 6px 0;font-size:14px;font-weight:700">Can I hide specific products by tag?</h4>
                    <p style="margin:0;font-size:13px;color:var(--sl-text-secondary)">Yes! In <strong>Settings → Product Tags</strong>, enter comma-separated tags. Any product with those tags will be hidden from the Quick Order page.</p>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection

{{-- QuickB2B — Quick Order Page (Self-Hosted for SHOPLINE) --}}
@php
    $shopSettings = $settings ?? [];
    $hideSku     = $shopSettings['hide_sku'] ?? false;
    $hideStock   = $shopSettings['hide_stock'] ?? false;
    $showImages  = ($shopSettings['show_images'] ?? false) && !empty($shop->storefront_access_token);
    $colspan     = 3;
    if (!$hideSku)   $colspan++;
    if (!$hideStock) $colspan++;
    if ($showImages) $colspan++;


@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Order — {{ $shop->shop_name ?? $shop->handle }}</title>
    @include('quick-order.partials.styles')
</head>
<body>

<div class="qb-app">

<input type="file" id="qb-csv-input" accept=".csv" hidden onchange="handleCSV(this)">

<div id="qb-progress" hidden>
    <span id="qb-progress-text">Updating product catalog...</span>
    <small id="qb-progress-pct"></small>
</div>

<header class="qb-header">
    <h1>Express Bulk Order</h1>
    <p>Search, select quantities, and add products to cart in one click.</p>
</header>

<main class="qb-main">

    <div class="qb-bar">
        <button class="qb-btn qb-btn-upload" onclick="document.getElementById('qb-csv-input').click()">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            Upload CSV
        </button>
        <a href="#" class="qb-link-download" onclick="event.preventDefault();window.open('/quick-order/' + window.qbHandle + '/sample-csv')">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Download Sample CSV
        </a>
        <span class="qb-bar-spacer"></span>
        <button class="qb-btn qb-btn-ghost" onclick="selectAllVisible()">Select All</button>
        <button class="qb-btn qb-btn-ghost" onclick="selectAllPages()">Select All Pages</button>
        <button class="qb-btn qb-btn-ghost" onclick="clearTableQty()">Clear All</button>
    </div>

    <small id="qb-csv-status" hidden></small>

    <div class="qb-search-row">
        <select id="qb-filter" class="qb-filter" onchange="filterProducts()">
            <option value="all">All Fields</option>
            <option value="title">Product Name</option>
            <option value="sku">SKU</option>
            <option value="tag">Tag</option>
            <option value="collection">Collection</option>
        </select>
        <div class="qb-search-wrap">
            <svg class="qb-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="search" id="qb-search" class="qb-search" placeholder="Search products by name, SKU, tag or collection..." oninput="filterProducts()">
        </div>
    </div>

    <div class="qb-card">
    <div class="qb-table-wrap">
    <table id="qb-table">
        <thead>
            <tr>
                @if($showImages)<th>Image</th>@endif
                <th>Product / Variant</th>
                @if(!$hideSku)<th class="qb-col-sku">SKU</th>@endif
                <th class="qb-col-price">Price</th>
                @if(!$hideStock)<th class="qb-col-stock">Stock</th>@endif
                <th class="qb-col-qty">Qty</th>
            </tr>
        </thead>
        <tbody>
            <tr><td colspan="{{ $colspan }}" class="qb-loading">Loading products...</td></tr>
        </tbody>
    </table>
    </div>

    <div id="qb-pagination"></div>
    </div>

    <div class="qb-actions">
        <button id="qb-btn-cart" onclick="addToCart()" class="qb-btn qb-btn-primary qb-btn-lg">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
            Add to Cart
        </button>
        <button id="qb-btn-draft" onclick="createDraftOrder()" class="qb-btn qb-btn-secondary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            Create Draft Order
        </button>
    </div>

    <div id="qb-msg" style="display:none"></div>
    <p id="qb-selected-info">All products included (quantity defaults to 1)</p>

</main>

<footer class="qb-footer">
    <div class="qb-help">
        <p><strong>CSV Format: Col1 = SKU / Name / ID, Col2 = Name (optional), Col3 = Qty (optional), Col4 = Tag (optional)</strong></p>
        <p><strong>SKU</strong> — SKU matches a single variant &nbsp;|&nbsp; <strong>Product Name</strong> — Name matches all variants &nbsp;|&nbsp; <strong>ID</strong> — ID matches a specific variant</p>
        <p><strong>Tag</strong> — Tag includes all products with that tag &nbsp;|&nbsp; Qty defaults to 1 if not specified</p>
        <p style="margin-top:8px"><strong>Add to Cart</strong> — Adds selected items directly to your store cart via the Storefront API.</p>
    </div>
    <small>Powered by Quick B2B for SHOPLINE</small>
</footer>

</div>{{-- .qb-app --}}

{{-- Pass data to JavaScript --}}
<script>
window.qbHandle      = @json($shop->handle);
window.qbApiBase     = @json(url("/quick-order/{$shop->handle}/api"));
window.qbStoreDomain = @json("{$shop->handle}.myshopline.com");
window.qbStorefrontToken = @json($shop->storefront_access_token);
window.qbSettings    = @json($shopSettings);

</script>

@include('quick-order.partials.scripts')

</body>
</html>

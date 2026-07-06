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
<html lang="{{ $shop->lang ?? 'en' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Order — {{ $shop->shop_name ?? $shop->handle }}</title>
    @include('quick-order.partials.styles')
</head>
<body style="margin:0; padding:0; background:#f6f6f7;">

<div class="qb-app">

<input type="file" id="qb-csv-input" accept=".csv" hidden onchange="handleCSV(this)">

<div id="qb-progress" hidden>
    <span id="qb-progress-text">Updating product catalog...</span>
    <small id="qb-progress-pct"></small>
</div>

<header class="qb-header">
    <h1>📋 Express Bulk Order</h1>
    <p>Bulk order products in one click.</p>
</header>

<main class="qb-main">

    <div class="qb-bar">
        <button class="btn-upload" onclick="document.getElementById('qb-csv-input').click()">📄 Upload CSV</button>
        <button class="btn-dark" onclick="window.open(window.qbApiBase + '/sample-csv')">📥 Sample</button>
        <span class="qb-sep"></span>
        <button onclick="selectAllVisible()">☑️ Select All</button>
        <button onclick="clearTableQty()">✖️ Deselect</button>
    </div>

    <small id="qb-csv-status" hidden></small>

    <div class="qb-search-row">
        <select id="qb-filter" class="qb-filter" onchange="filterProducts()">
            <option value="all">🔍 All</option>
            <option value="title">📦 Product Name</option>
            <option value="sku">🔢 SKU</option>
            <option value="tag">🏷️ Tag</option>
            <option value="collection">📁 Collection</option>
        </select>
        <input type="search" id="qb-search" class="qb-search" placeholder="Type to search..." oninput="filterProducts()">
    </div>

    <div class="qb-card">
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
            <tr><td colspan="{{ $colspan }}">Loading products...</td></tr>
        </tbody>
    </table>

    <div id="qb-pagination"></div>
    </div>

    <div class="qb-bar" style="margin-top:12px">
        <button id="qb-btn-cart" onclick="addToCart()" class="btn-primary">🛒 Add to Cart</button>
        <button id="qb-btn-draft" onclick="createDraftOrder()" class="btn-dark">📧 Draft Order</button>
        <button id="qb-btn-clear" onclick="clearStoreCart()" class="btn-danger">Clear Cart</button>
    </div>
    <div id="qb-msg" style="display:none;text-align:center;padding:8px 12px;border-radius:6px;margin-top:8px;font-size:13px;font-weight:500"></div>
    <p id="qb-selected-info" style="text-align:center;font-size:12px;color:#6d7175;margin-top:4px">
        All products included (qty=1)
    </p>

</main>

<footer class="qb-footer">
    <div class="qb-help">
        <p><strong>📄 CSV Columns:</strong> Col1 (SKU/Name/ID), Col2 (Name), Col3 (Qty), Col4 (Tag)</p>
        <p>🔹 <strong>SKU</strong> = 1 variant &nbsp;|&nbsp; 🔹 <strong>Name</strong> = ALL variants &nbsp;|&nbsp; 🔹 <strong>ID</strong> = specific variant</p>
        <p>🔹 <strong>Tag</strong> = all products with that tag &nbsp;|&nbsp; Col 2+3+4 are optional, Qty defaults to 1</p>
        <p style="margin-top:8px"><strong>🛒 Add to Cart</strong> — Adds selected items to your cart via Storefront API.</p>
    </div>
    <small>Powered by QuickB2B — Built with ❤️</small>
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

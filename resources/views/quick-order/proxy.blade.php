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

    // ── Translations (keyed by SHOPLINE lang code) ──────────────
    $langCode = $shop->lang ?? 'en';
    $allTranslations = [
        'en' => [
            'title'         => 'Express Bulk Order',
            'subtitle'      => 'Search, select quantities, and add products to cart in one click.',
            'uploadCsv'     => 'Upload CSV',
            'downloadCsv'   => 'Download Sample CSV',
            'selectAll'     => 'Select All',
            'clearAll'      => 'Clear All',
            'selectAllPages' => 'Select All Pages',
            'selectAllPagesConfirm' => 'Select ALL products across all pages? This may take a moment.',
            'selectingAll'  => 'Fetching all products...',
            'productsSelected' => 'products selected across all pages.',
            'selectAllFailed' => 'Could not select all products.',
            'allFields'     => 'All Fields',
            'productName'   => 'Product Name',
            'sku'           => 'SKU',
            'tag'           => 'Tag',
            'collection'    => 'Collection',
            'searchPlaceholder' => 'Search products by name, SKU, tag or collection...',
            'image'         => 'Image',
            'productVariant'=> 'Product / Variant',
            'price'         => 'Price',
            'stock'         => 'Stock',
            'qty'           => 'Qty',
            'loading'       => 'Loading products...',
            'addToCart'     => 'Add to Cart',
            'createDraft'   => 'Create Draft Order',
            'noProducts'    => 'No products found.',
            'progressText'  => 'Updating product catalog...',
            'selectedInfo'  => 'All products included (quantity defaults to 1)',
            'csvFormat'     => 'CSV Format: Col1 = SKU / Name / ID, Col2 = Name (optional), Col3 = Qty (optional), Col4 = Tag (optional)',
            'csvSku'        => 'SKU matches a single variant',
            'csvName'       => 'Name matches all variants',
            'csvId'         => 'ID matches a specific variant',
            'csvTag'        => 'Tag includes all products with that tag',
            'csvQtyDefault' => 'Qty defaults to 1 if not specified',
            'cartHelp'      => 'Add to Cart — Adds selected items directly to your store cart via the Storefront API.',
            'poweredBy'     => 'Powered by Quick B2B for SHOPLINE',
            'enterQty'      => 'Please enter quantities first.',
            'csvProcessed'  => 'CSV processed: {n} items matched.',
            'csvProcessing' => 'Processing {n} rows...',
            'draftSuccess'  => 'Draft order created!',
            'draftQueued'   => 'Large order queued.',
            'draftFailed'   => 'Draft order failed. Please try again.',
            'cartFailed'    => 'Cart failed',
            'belowMin'      => 'item(s) below min qty',
            'aboveMax'      => 'item(s) above max qty',
            'draftEmail'    => 'Enter email to receive the draft order invoice:',
            'creatingCart'  => 'Creating cart...',
            'creatingDraft' => 'Creating...',
            'addingItems'   => 'Adding',
            'redirecting'   => 'Redirecting...',
            'prev'          => '← Prev',
            'next'          => 'Next →',
            'perPage'       => 'per page',
            'clearAllConfirm' => 'Remove all quantities you entered?',
            'cartLimitMsg'   => 'Please use "Create Draft Order" instead for large orders.',
        ],
        'zh-hans-cn' => [
            'title' => '快速批量下单', 'subtitle' => '搜索、选择数量，一键加入购物车。',
            'uploadCsv' => '上传CSV', 'downloadCsv' => '下载CSV模板',
            'selectAll' => '全选', 'clearAll' => '清除全部',
            'selectAllPages' => '全选所有页', 'selectAllPagesConfirm' => '确定要选择所有页面的全部商品吗？可能需要一些时间。',
            'selectingAll' => '正在获取所有商品...', 'productsSelected' => '件商品已选中（所有页面）。',
            'selectAllFailed' => '无法选择全部商品。',
            'allFields' => '全部字段', 'productName' => '商品名称',
            'sku' => 'SKU', 'tag' => '标签', 'collection' => '分类',
            'searchPlaceholder' => '按名称、SKU、标签或分类搜索...',
            'image' => '图片', 'productVariant' => '商品/规格', 'price' => '价格',
            'stock' => '库存', 'qty' => '数量', 'loading' => '正在加载商品...',
            'addToCart' => '加入购物车', 'createDraft' => '创建草稿订单',
            'noProducts' => '未找到商品。', 'progressText' => '正在更新商品目录...',
            'selectedInfo' => '已包含全部商品（数量默认为1）',
            'csvFormat' => 'CSV格式：第1列=SKU/名称/ID，第2列=名称（可选），第3列=数量（可选），第4列=标签（可选）',
            'csvSku' => 'SKU 匹配单个规格', 'csvName' => '名称 匹配所有规格',
            'csvId' => 'ID 匹配特定规格', 'csvTag' => '标签 包含该标签的所有商品',
            'csvQtyDefault' => '未指定数量时默认为1',
            'cartHelp' => '加入购物车 — 通过Storefront API将所选商品直接添加到商店购物车。',
            'poweredBy' => '由 Quick B2B for SHOPLINE 提供支持',
            'enterQty' => '请先输入数量。', 'csvProcessed' => 'CSV已处理：匹配{n}个商品。',
            'draftSuccess' => '草稿订单已创建！', 'draftQueued' => '大订单已排队。',
            'draftFailed' => '草稿订单失败，请重试。', 'cartFailed' => '购物车操作失败',
            'belowMin' => '件商品低于最小数量', 'aboveMax' => '件商品超过最大数量',
            'draftEmail' => '请输入接收草稿订单发票的邮箱：',
            'creatingCart' => '正在创建购物车...', 'creatingDraft' => '创建中...', 'addingItems' => '正在添加',
            'redirecting' => '正在跳转...', 'prev' => '← 上一页', 'next' => '下一页 →',
            'perPage' => '条/页', 'clearAllConfirm' => '确认清除所有数量？',
            'csvProcessing' => '正在处理 {n} 行...',
        ],
        'ja' => [
            'title' => '一括発注', 'subtitle' => '商品を検索して数量を選択し、カートに追加。',
            'uploadCsv' => 'CSVアップロード', 'downloadCsv' => 'サンプルCSV',
            'selectAll' => '全て選択', 'clearAll' => 'クリア',
            'selectAllPages' => '全ページ選択', 'selectAllPagesConfirm' => '全ページの商品をすべて選択しますか？時間がかかる場合があります。',
            'selectingAll' => '全商品を取得中...', 'productsSelected' => '件選択しました（全ページ）。',
            'selectAllFailed' => '全商品を選択できませんでした。',
            'allFields' => '全項目', 'productName' => '商品名',
            'sku' => 'SKU', 'tag' => 'タグ', 'collection' => 'コレクション',
            'searchPlaceholder' => '名前、SKU、タグ、コレクションで検索...',
            'image' => '画像', 'productVariant' => '商品/バリエーション', 'price' => '価格',
            'stock' => '在庫', 'qty' => '数量', 'loading' => '読み込み中...',
            'addToCart' => 'カートに追加', 'createDraft' => '下書き注文作成',
            'noProducts' => '商品が見つかりません。', 'progressText' => '商品カタログを更新中...',
            'selectedInfo' => '全商品が含まれます（数量のデフォルトは1）',
            'csvFormat' => 'CSV形式：列1=SKU/名前/ID、列2=名前（任意）、列3=数量（任意）、列4=タグ（任意）',
            'csvSku' => 'SKU は単一バリエーションに一致', 'csvName' => '名前 は全バリエーションに一致',
            'csvId' => 'ID は特定バリエーションに一致', 'csvTag' => 'タグ はそのタグを持つ全商品を含む',
            'csvQtyDefault' => '数量未指定時は1',
            'cartHelp' => 'カートに追加 — Storefront API経由で選択商品をカートに追加します。',
            'poweredBy' => 'Quick B2B for SHOPLINE',
            'enterQty' => '数量を入力してください。', 'csvProcessed' => 'CSV処理完了：{n}件一致。',
            'draftSuccess' => '下書き注文を作成しました！', 'draftQueued' => '大量注文をキューに入れました。',
            'draftFailed' => '下書き注文の作成に失敗しました。', 'cartFailed' => 'カート操作失敗',
            'belowMin' => '件が最小数量未満', 'aboveMax' => '件が最大数量超過',
            'draftEmail' => '下書き注文の請求書を受け取るメールアドレス：',
            'creatingCart' => 'カート作成中...', 'creatingDraft' => '作成中...', 'addingItems' => '追加中',
            'redirecting' => 'リダイレクト中...', 'prev' => '← 前', 'next' => '次 →',
            'perPage' => '件/ページ', 'clearAllConfirm' => '数量をすべてクリアしますか？',
            'csvProcessing' => '{n}行処理中...',
        ],
    ];
    // Fallback to English if lang not in our list
    $t = $allTranslations[$langCode] ?? $allTranslations['en'];
@endphp

<!DOCTYPE html>
<html lang="{{ $shop->lang ?? 'en' }}">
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
    <span id="qb-progress-text">{{ $t['progressText'] }}</span>
    <small id="qb-progress-pct"></small>
</div>

<header class="qb-header">
    <h1>{{ $t['title'] }}</h1>
    <p>{{ $t['subtitle'] }}</p>
</header>

<main class="qb-main">

    <div class="qb-bar">
        <button class="qb-btn qb-btn-upload" onclick="document.getElementById('qb-csv-input').click()">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            {{ $t['uploadCsv'] }}
        </button>
        <a href="#" class="qb-link-download" onclick="event.preventDefault();window.open('/quick-order/' + window.qbHandle + '/sample-csv')">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            {{ $t['downloadCsv'] }}
        </a>
        <span class="qb-bar-spacer"></span>
        <button class="qb-btn qb-btn-ghost" onclick="selectAllVisible()">{{ $t['selectAll'] }}</button>
        <button class="qb-btn qb-btn-ghost" onclick="selectAllPages()">{{ $t['selectAllPages'] ?? 'Select All Pages' }}</button>
        <button class="qb-btn qb-btn-ghost" onclick="clearTableQty()">{{ $t['clearAll'] }}</button>
    </div>

    <small id="qb-csv-status" hidden></small>

    <div class="qb-search-row">
        <select id="qb-filter" class="qb-filter" onchange="filterProducts()">
            <option value="all">{{ $t['allFields'] }}</option>
            <option value="title">{{ $t['productName'] }}</option>
            <option value="sku">{{ $t['sku'] }}</option>
            <option value="tag">{{ $t['tag'] }}</option>
            <option value="collection">{{ $t['collection'] }}</option>
        </select>
        <div class="qb-search-wrap">
            <svg class="qb-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="search" id="qb-search" class="qb-search" placeholder="{{ $t['searchPlaceholder'] }}" oninput="filterProducts()">
        </div>
    </div>

    <div class="qb-card">
    <div class="qb-table-wrap">
    <table id="qb-table">
        <thead>
            <tr>
                @if($showImages)<th>{{ $t['image'] }}</th>@endif
                <th>{{ $t['productVariant'] }}</th>
                @if(!$hideSku)<th class="qb-col-sku">{{ $t['sku'] }}</th>@endif
                <th class="qb-col-price">{{ $t['price'] }}</th>
                @if(!$hideStock)<th class="qb-col-stock">{{ $t['stock'] }}</th>@endif
                <th class="qb-col-qty">{{ $t['qty'] }}</th>
            </tr>
        </thead>
        <tbody>
            <tr><td colspan="{{ $colspan }}" class="qb-loading">{{ $t['loading'] }}</td></tr>
        </tbody>
    </table>
    </div>

    <div id="qb-pagination"></div>
    </div>

    <div class="qb-actions">
        <button id="qb-btn-cart" onclick="addToCart()" class="qb-btn qb-btn-primary qb-btn-lg">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
            {{ $t['addToCart'] }}
        </button>
        <button id="qb-btn-draft" onclick="createDraftOrder()" class="qb-btn qb-btn-secondary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            {{ $t['createDraft'] }}
        </button>
    </div>

    <div id="qb-msg" style="display:none"></div>
    <p id="qb-selected-info">{{ $t['selectedInfo'] }}</p>

</main>

<footer class="qb-footer">
    <div class="qb-help">
        <p><strong>{{ $t['csvFormat'] }}</strong></p>
        <p><strong>SKU</strong> — {{ $t['csvSku'] }} &nbsp;|&nbsp; <strong>{{ $t['productName'] }}</strong> — {{ $t['csvName'] }} &nbsp;|&nbsp; <strong>ID</strong> — {{ $t['csvId'] }}</p>
        <p><strong>{{ $t['tag'] }}</strong> — {{ $t['csvTag'] }} &nbsp;|&nbsp; {{ $t['csvQtyDefault'] }}</p>
        <p style="margin-top:8px"><strong>{{ $t['addToCart'] }}</strong> — {{ $t['cartHelp'] }}</p>
    </div>
    <small>{{ $t['poweredBy'] }}</small>
    <span style="margin-left:12px;font-size:11px">🌐 <span id="google_translate_element" style="display:inline-block"></span></span>
</footer>

</div>{{-- .qb-app --}}

{{-- Pass data to JavaScript --}}
<script>
window.qbHandle      = @json($shop->handle);
window.qbApiBase     = @json(url("/quick-order/{$shop->handle}/api"));
window.qbStoreDomain = @json("{$shop->handle}.myshopline.com");
window.qbStorefrontToken = @json($shop->storefront_access_token);
window.qbSettings    = @json($shopSettings);
window.qbLangCode    = @json($langCode);
window.qbT           = @json($t);
</script>

@include('quick-order.partials.scripts')

{{-- Google Translate — shows in footer 🌐 --}}
<script>
function googleTranslateElementInit() {
  new google.translate.TranslateElement({
    pageLanguage: '{{ $langCode }}',
    layout: google.translate.TranslateElement.InlineLayout.SIMPLE
  }, 'google_translate_element');
}
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async defer></script>

</body>
</html>

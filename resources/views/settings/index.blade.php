@extends('layouts.app')

@section('title', 'Quick Order Settings')

@section('content')

{{-- Page Header --}}
<!-- <div class="sl-page-header">
    <h2>Quick Order Page Settings</h2>
    <p>Customize how the Quick Order page looks and behaves for your customers.</p>
</div> -->

<div class="sl-row" style="margin-top:20px">

    {{-- Settings Form --}}
    <div class="sl-col-8">
        <div class="sl-card">
            <div class="sl-card-header">
                <i class="bi bi-sliders"></i> Configuration
            </div>
            <div class="sl-card-body">
                <form method="POST" action="{{ shop_route('settings.save') }}" onsubmit="return validateSettingsForm()">
                    @csrf

                    {{-- Quantity Limits --}}
                    <div class="sl-section-title">Quantity Limits</div>
                    <p style="color:var(--sl-text-secondary);font-size:13px;margin-bottom:14px">
                        Set global minimum &amp; maximum quantity for all products. Leave empty for no limit.
                    </p>
                    <div class="sl-row">
                        <div class="sl-col-6">
                            <div class="sl-form-group">
                                <label class="sl-label">Minimum Qty <span class="sl-label-hint">(optional)</span></label>
                                <input type="number" name="min_qty" id="min_qty" class="sl-input @error('min_qty') is-invalid @enderror"
                                       value="{{ old('min_qty', $settings['min_qty'] ?? '') }}" min="1" max="99999" placeholder="No limit">
                                <div class="sl-hint">Customer must order at least this many per variant.</div>
                                @error('min_qty')<div class="sl-hint sl-hint-warning">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="sl-col-6">
                            <div class="sl-form-group">
                                <label class="sl-label">Maximum Qty <span class="sl-label-hint">(optional)</span></label>
                                <input type="number" name="max_qty" id="max_qty" class="sl-input @error('max_qty') is-invalid @enderror"
                                       value="{{ old('max_qty', $settings['max_qty'] ?? '') }}" min="1" max="99999" placeholder="No limit">
                                <div class="sl-hint">Customer cannot order more than this per variant.</div>
                                @error('max_qty')<div class="sl-hint sl-hint-warning">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div id="qty-validation-msg" class="sl-hint sl-hint-warning" style="display:none"></div>

                    <hr class="sl-divider">

                    {{-- Visibility --}}
                    <div class="sl-section-title">Visibility</div>
                    <p style="color:var(--sl-text-secondary);font-size:13px;margin-bottom:14px">
                        Choose which columns &amp; controls to show on the Quick Order page.
                    </p>
                    <div class="sl-check-group">
                        <label class="sl-check-item">
                            <input type="checkbox" name="hide_oos" value="1" {{ ($settings['hide_oos'] ?? true) ? 'checked' : '' }}>
                            <span class="sl-check-label">
                                Hide out-of-stock products
                                <small>Products with zero inventory won't appear in the list.</small>
                            </span>
                        </label>
                        <label class="sl-check-item">
                            <input type="checkbox" name="hide_sku" value="1" {{ ($settings['hide_sku'] ?? false) ? 'checked' : '' }}>
                            <span class="sl-check-label">
                                Hide SKU column
                                <small>Removes the SKU column from the product table.</small>
                            </span>
                        </label>
                        <label class="sl-check-item">
                            <input type="checkbox" name="hide_stock" value="1" {{ ($settings['hide_stock'] ?? false) ? 'checked' : '' }}>
                            <span class="sl-check-label">
                                Hide Stock column
                                <small>Removes the stock availability column.</small>
                            </span>
                        </label>
                    </div>

                    <hr class="sl-divider">

                    {{-- Product Images --}}
                    <div class="sl-section-title">Product Images</div>
                    <p style="color:var(--sl-text-secondary);font-size:13px;margin-bottom:14px">
                        Show product thumbnails in the table.
                        <strong style="color:#92400E">⚠️ Enabling this may slow down the page</strong> for stores with many products.
                    </p>
                    <label class="sl-check-item">
                        <input type="checkbox" name="show_images" value="1" {{ ($settings['show_images'] ?? false) ? 'checked' : '' }}>
                        <span class="sl-check-label">
                            Show product images
                            <small>Display product thumbnails in the Quick Order table.</small>
                        </span>
                    </label>

                    <hr class="sl-divider">

                    {{-- Tag Filtering --}}
                    <div class="sl-section-title">Product Tags</div>
                    <p style="color:var(--sl-text-secondary);font-size:13px;margin-bottom:14px">
                        Products with these tags will be <strong>hidden</strong> from the Quick Order page.
                        Separate multiple tags with commas.
                    </p>
                    <div class="sl-form-group">
                        <input type="text" name="hide_tags" class="sl-input"
                               value="{{ implode(', ', $settings['hide_tags'] ?? []) }}"
                               placeholder="e.g. clearance, discontinued, wholesale-only">
                        <div class="sl-hint">Comma-separated. Products with these tags won't appear in the list.</div>
                    </div>

                    <div style="margin-top:24px;display:flex;justify-content:flex-end">
                        <button type="submit" class="sl-btn sl-btn-primary">
                            <i class="bi bi-check-lg"></i> Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="sl-col-4">
        <div class="sl-card">
            <div class="sl-card-header">
                <i class="bi bi-link-45deg"></i> Quick Order Link
            </div>
            <div class="sl-card-body">
                @if($shop)
                    <p style="font-size:13px;color:var(--sl-text-secondary);margin-bottom:10px">Share this link with your B2B customers:</p>
                    <div class="sl-input-group">
                        <span class="sl-input-group-text"><i class="bi bi-link"></i></span>
                        <input type="text" class="sl-input" style="font-size:12px"
                               value="{{ route('quick-order.page', ['handle' => $shop->handle]) }}" readonly
                               onclick="this.select()">
                    </div>
                    <div class="sl-hint" style="margin-top:10px">Add this link to your store navigation for easy customer access.</div>
                @endif
            </div>
        </div>

        <div class="sl-card" style="margin-top:16px">
            <div class="sl-card-header">
                <i class="bi bi-arrow-repeat"></i> Refresh Catalog
            </div>
            <div class="sl-card-body">
                <p style="font-size:13px;color:var(--sl-text-secondary);margin-bottom:12px">
                    After changing tag filters or visibility settings, refresh the catalog to apply changes immediately.
                </p>
                <button type="button" id="btn-refresh-catalog" class="sl-btn sl-btn-primary sl-btn-sm" onclick="refreshCatalog()">
                    <i class="bi bi-arrow-repeat"></i> Refresh Now
                </button>
                <div id="refresh-status" class="sl-hint" style="margin-top:8px;display:none"></div>
            </div>
        </div>

        <div class="sl-card" style="margin-top:16px">
            <div class="sl-card-header">
                <i class="bi bi-info-circle"></i> Tips
            </div>
            <div class="sl-card-body">
                <ul style="margin:0;padding-left:18px;font-size:13px;color:var(--sl-text-secondary);line-height:1.8">
                    <li>Changes apply immediately to the Quick Order page.</li>
                    <li>Min/Max quantities are enforced on both page and server.</li>
                    <li>Use <strong>Refresh Catalog</strong> above after changing tag or visibility settings.</li>
                    <li>Catalog auto-refreshes <strong>daily at 3 AM</strong> — no manual action needed for routine updates.</li>
                </ul>
            </div>
        </div>
    </div>

</div>

<script>
function validateSettingsForm() {
    var min = parseInt(document.getElementById('min_qty').value) || 0;
    var max = parseInt(document.getElementById('max_qty').value) || 0;
    var msgEl = document.getElementById('qty-validation-msg');

    if (min > 0 && max > 0 && min > max) {
        msgEl.textContent = 'Minimum quantity (' + min + ') cannot be greater than maximum quantity (' + max + ').';
        msgEl.style.display = 'block';
        document.getElementById('min_qty').style.borderColor = 'var(--sl-danger)';
        document.getElementById('max_qty').style.borderColor = 'var(--sl-danger)';
        return false;
    }

    msgEl.style.display = 'none';
    return true;
}

function refreshCatalog() {
    var btn = document.getElementById('btn-refresh-catalog');
    var status = document.getElementById('refresh-status');
    if (btn.disabled) return; // already running

    btn.disabled = true;
    btn.innerHTML = '<span style="display:inline-block;width:14px;height:14px;border:2px solid #fff;border-top-color:transparent;border-radius:50%;animation:slSpin 0.7s linear infinite;margin-right:4px;vertical-align:middle"></span> Starting...';
    status.style.display = 'block';
    status.textContent = 'Starting catalog refresh...';
    status.style.color = 'var(--sl-text-secondary)';

    fetch('{{ url("/quick-order/" . $shop->handle . "/api/products/refresh") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
    })
    .then(function(r) { return r.json(); })
    .then(function() {
        pollCatalogStatus();
    })
    .catch(function() {
        status.textContent = 'Failed to start refresh. Please try again.';
        status.style.color = '#991B1B';
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Refresh Now';
    });
}

var pollTimer = null;
function pollCatalogStatus() {
    var btn = document.getElementById('btn-refresh-catalog');
    var status = document.getElementById('refresh-status');
    status.style.display = 'block';

    if (pollTimer) clearInterval(pollTimer);
    pollTimer = setInterval(function() {
        fetch('{{ url("/quick-order/" . $shop->handle . "/api/products/status") }}')
            .then(function(r) { return r.json(); })
            .then(function(s) {
                var running = ['starting','querying','processing','downloading','parsing'].indexOf(s.status) >= 0;
                if (running) {
                    btn.innerHTML = '<span style="display:inline-block;width:14px;height:14px;border:2px solid #fff;border-top-color:transparent;border-radius:50%;animation:slSpin 0.7s linear infinite;margin-right:4px;vertical-align:middle"></span> Refreshing ' + (s.percent || 0) + '%';
                    status.textContent = (s.records ? s.records + ' records processed...' : 'Processing product catalog...');
                    status.style.color = 'var(--sl-text-secondary)';
                } else if (s.status === 'complete') {
                    clearInterval(pollTimer);
                    pollTimer = null;
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-check-lg"></i> Done';
                    status.textContent = 'Catalog refreshed successfully! Products are up to date.';
                    status.style.color = '#065F46';
                    setTimeout(function() {
                        btn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Refresh Now';
                    }, 5000);
                } else {
                    clearInterval(pollTimer);
                    pollTimer = null;
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Refresh Now';
                    status.style.display = 'none';
                }
            });
    }, 3000);
}

// On page load: check if catalog refresh is already running
(function() {
    fetch('{{ url("/quick-order/" . $shop->handle . "/api/products/status") }}')
        .then(function(r) { return r.json(); })
        .then(function(s) {
            var running = ['starting','querying','processing','downloading','parsing'].indexOf(s.status) >= 0;
            if (running) {
                var btn = document.getElementById('btn-refresh-catalog');
                var status = document.getElementById('refresh-status');
                btn.disabled = true;
                btn.innerHTML = '<span style="display:inline-block;width:14px;height:14px;border:2px solid #fff;border-top-color:transparent;border-radius:50%;animation:slSpin 0.7s linear infinite;margin-right:4px;vertical-align:middle"></span> Refreshing ' + (s.percent || 0) + '%';
                status.style.display = 'block';
                status.textContent = (s.records ? s.records + ' records processed...' : 'Catalog refresh in progress...');
                status.style.color = 'var(--sl-text-secondary)';
                pollCatalogStatus();
            }
        })
        .catch(function() {});
})();
</script>
@endsection

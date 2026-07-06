@extends('layouts.app')

@section('title', 'Quick Order Settings')

@section('content')

{{-- Page Header --}}
<div class="sl-page-header">
    <h2>Quick Order Settings</h2>
    <p>Customize how the Quick Order page looks and behaves for your customers.</p>
</div>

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
                        <label class="sl-check-item">
                            <input type="checkbox" name="show_images" value="1" {{ ($settings['show_images'] ?? false) ? 'checked' : '' }}>
                            <span class="sl-check-label">
                                Show product images
                                <small>⚠️ May slow down the page for stores with large catalogs.</small>
                            </span>
                        </label>
                    </div>

                    <hr class="sl-divider">

                    {{-- Tag Filtering --}}
                    <div class="sl-section-title">Product Tags to Hide</div>
                    <div class="sl-form-group">
                        <input type="text" name="hide_tags" class="sl-input"
                               value="{{ implode(', ', $settings['hide_tags'] ?? []) }}"
                               placeholder="e.g. clearance, discontinued, wholesale-only">
                        <div class="sl-hint">Comma-separated. Products with these tags won't appear in the list.</div>
                    </div>

                    <div style="margin-top:20px">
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
    document.getElementById('min_qty').style.borderColor = '';
    document.getElementById('max_qty').style.borderColor = '';
    return true;
}
</script>
@endsection

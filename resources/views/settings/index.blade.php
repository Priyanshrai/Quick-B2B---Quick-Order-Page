@extends('layouts.app')

@section('title', 'Quick Order Settings')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h3><i class="bi bi-sliders"></i> Quick Order Settings</h3>
            <p class="text-muted">Customize how the Quick Order page looks and behaves for your customers.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ shop_route('settings.save') }}" onsubmit="return validateSettingsForm()">
                        @csrf

                        {{-- Quantity Limits --}}
                        <h5 class="mb-3">📊 Quantity Limits</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Minimum Qty</label>
                                <input type="number" name="min_qty" id="min_qty" class="form-control @error('min_qty') is-invalid @enderror"
                                       value="{{ old('min_qty', $settings['min_qty'] ?? '') }}" min="1" max="99999" placeholder="No limit">
                                @error('min_qty')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Customer must order at least this many per variant.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Maximum Qty</label>
                                <input type="number" name="max_qty" id="max_qty" class="form-control @error('max_qty') is-invalid @enderror"
                                       value="{{ old('max_qty', $settings['max_qty'] ?? '') }}" min="1" max="99999" placeholder="No limit">
                                @error('max_qty')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="text-muted">Customer cannot order more than this per variant.</small>
                            </div>
                            <div class="col-12">
                                <div id="qty-validation-msg" class="text-danger" style="display:none;font-size:13px"></div>
                            </div>
                        </div>

                        {{-- Visibility --}}
                        <h5 class="mb-3">👁️ Visibility</h5>
                        <div class="mb-4">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="hide_oos" value="1"
                                       id="hide_oos" {{ ($settings['hide_oos'] ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="hide_oos">Hide out-of-stock products</label>
                            </div>
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="hide_sku" value="1"
                                       id="hide_sku" {{ ($settings['hide_sku'] ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="hide_sku">Hide SKU column</label>
                            </div>
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="hide_stock" value="1"
                                       id="hide_stock" {{ ($settings['hide_stock'] ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="hide_stock">Hide Stock column</label>
                            </div>
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="show_images" value="1"
                                       id="show_images" {{ ($settings['show_images'] ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="show_images">
                                    Show product images
                                    <small class="text-warning">⚠️ May slow down page for large catalogs</small>
                                </label>
                            </div>
                        </div>

                        {{-- Tag Filtering --}}
                        <h5 class="mb-3">🏷️ Product Tags to Hide</h5>
                        <div class="mb-4">
                            <input type="text" name="hide_tags" class="form-control"
                                   value="{{ implode(', ', $settings['hide_tags'] ?? []) }}"
                                   placeholder="e.g. clearance, discontinued, wholesale-only">
                            <small class="text-muted">Comma-separated. Products with these tags won't appear.</small>
                        </div>

                        <button type="submit" class="btn btn-primary">💾 Save Settings</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">📋 Quick Order Link</div>
                <div class="card-body">
                    @if($shop)
                        <p>Share this link with your B2B customers:</p>
                        <div class="input-group">
                            <input type="text" class="form-control form-control-sm"
                                   value="{{ route('quick-order.page', ['handle' => $shop->handle]) }}" readonly
                                   onclick="this.select()">
                        </div>
                        <small class="text-muted mt-2 d-block">
                            Add this link to your store navigation for easy access.
                        </small>
                    @endif
                </div>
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
        msgEl.textContent = '❌ Minimum quantity (' + min + ') cannot be greater than maximum quantity (' + max + ').';
        msgEl.style.display = 'block';
        document.getElementById('min_qty').classList.add('is-invalid');
        document.getElementById('max_qty').classList.add('is-invalid');
        return false;
    }

    // Clear previous client-side error
    msgEl.style.display = 'none';
    document.getElementById('min_qty').classList.remove('is-invalid');
    document.getElementById('max_qty').classList.remove('is-invalid');
    return true;
}
</script>
@endsection

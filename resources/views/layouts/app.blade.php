<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quick B2B') — SHOPLINE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* ================================================================
           SHOPLINE OFFICIAL DESIGN LANGUAGE — Embedded App UI
           Clean, professional, consistent with SHOPLINE Admin
           ================================================================ */

        :root {
            /* ── Primary Palette ── */
            --sl-blue:          #1976D2;
            --sl-blue-hover:    #1565C0;
            --sl-blue-light:    #E3F2FD;
            --sl-blue-lighter:  #F0F7FF;

            /* ── Neutrals ── */
            --sl-bg:            #F5F7FA;
            --sl-surface:       #FFFFFF;
            --sl-surface-hover: #F9FAFB;
            --sl-border:        #E5E7EB;
            --sl-border-light:  #F0F1F3;

            /* ── Text ── */
            --sl-text:          #1A1A1A;
            --sl-text-secondary:#6B7280;
            --sl-text-muted:    #9CA3AF;

            /* ── Semantic ── */
            --sl-success:       #10B981;
            --sl-success-light: #ECFDF5;
            --sl-warning:       #F59E0B;
            --sl-warning-light: #FFFBEB;
            --sl-danger:        #EF4444;
            --sl-danger-light:  #FEF2F2;
            --sl-info:          #3B82F6;
            --sl-info-light:    #EFF6FF;

            /* ── Spacing & Shape ── */
            --sl-radius-sm:     6px;
            --sl-radius:        8px;
            --sl-radius-lg:     12px;
            --sl-shadow-sm:     0 1px 2px rgba(0,0,0,0.05);
            --sl-shadow:        0 1px 3px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.04);
            --sl-shadow-md:     0 4px 6px rgba(0,0,0,0.06), 0 2px 4px rgba(0,0,0,0.04);

            /* ── Typography ── */
            --sl-font:          'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --sl-font-mono:     'SF Mono', 'Fira Code', 'Cascadia Code', monospace;
        }

        * { box-sizing: border-box; }

        html, body {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            font-family: var(--sl-font);
            font-size: 14px;
            line-height: 1.5;
            color: var(--sl-text);
            background: var(--sl-bg);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ── App Shell (embedded inside Shopline iframe) ── */
        .sl-app {
            display: flex;
            flex-direction: column;
            width: 100%;
            max-width: 100%;
        }

        /* ── Top Bar ── */
        .sl-topbar {
            background: var(--sl-surface);
            border-bottom: 1px solid var(--sl-border);
            padding: 0 24px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .sl-topbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 16px;
            color: var(--sl-text);
            text-decoration: none;
            letter-spacing: -0.3px;
        }

        .sl-topbar-brand:hover { color: var(--sl-blue); }

        .sl-topbar-brand .sl-logo {
            width: 32px;
            height: 32px;
            background: var(--sl-blue);
            border-radius: var(--sl-radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 16px;
        }

        .sl-topbar-nav {
            display: flex;
            align-items: center;
            gap: 2px;
        }

        .sl-topbar-nav a {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: var(--sl-radius-sm);
            font-size: 13px;
            font-weight: 500;
            color: var(--sl-text-secondary);
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .sl-topbar-nav a:hover {
            background: var(--sl-blue-lighter);
            color: var(--sl-blue);
        }

        .sl-topbar-nav a.active {
            background: var(--sl-blue-light);
            color: var(--sl-blue);
            font-weight: 600;
        }

        .sl-topbar-nav a i { font-size: 15px; }

        .sl-topbar-meta {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sl-store-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: var(--sl-bg);
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            color: var(--sl-text-secondary);
        }

        .sl-store-badge i { color: var(--sl-blue); font-size: 14px; }

        /* ── Page Header ── */
        .sl-page-header {
            padding: 20px 24px 0;
        }

        .sl-page-header h2 {
            margin: 0 0 4px 0;
            font-size: 22px;
            font-weight: 700;
            color: var(--sl-text);
            letter-spacing: -0.3px;
        }

        .sl-page-header p {
            margin: 0;
            font-size: 14px;
            color: var(--sl-text-secondary);
        }

        /* ── Main Content ── */
        .sl-content {
            padding: 16px 24px 20px;
        }

        /* ── Cards ── */
        .sl-card {
            background: var(--sl-surface);
            border: 1px solid var(--sl-border);
            border-radius: var(--sl-radius);
            box-shadow: var(--sl-shadow-sm);
            overflow: hidden;
        }

        .sl-card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--sl-border-light);
            font-weight: 600;
            font-size: 14px;
            color: var(--sl-text);
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--sl-surface);
        }

        .sl-card-header i { color: var(--sl-blue); font-size: 16px; }

        .sl-card-body {
            padding: 20px;
        }

        .sl-card-footer {
            padding: 14px 20px;
            border-top: 1px solid var(--sl-border-light);
            background: var(--sl-bg);
        }

        /* ── Buttons ── */
        .sl-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: var(--sl-radius-sm);
            font-size: 13px;
            font-weight: 600;
            font-family: var(--sl-font);
            line-height: 1.4;
            cursor: pointer;
            border: 1px solid transparent;
            text-decoration: none;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .sl-btn:active { transform: scale(0.98); }

        .sl-btn-primary {
            background: var(--sl-blue);
            color: #fff;
            border-color: var(--sl-blue);
        }
        .sl-btn-primary:hover {
            background: var(--sl-blue-hover);
            border-color: var(--sl-blue-hover);
        }

        .sl-btn-secondary {
            background: var(--sl-surface);
            color: var(--sl-text);
            border-color: var(--sl-border);
        }
        .sl-btn-secondary:hover {
            background: var(--sl-surface-hover);
            border-color: #D1D5DB;
        }

        .sl-btn-danger {
            background: var(--sl-surface);
            color: var(--sl-danger);
            border-color: var(--sl-danger);
        }
        .sl-btn-danger:hover {
            background: var(--sl-danger-light);
        }

        .sl-btn-success {
            background: var(--sl-success);
            color: #fff;
            border-color: var(--sl-success);
        }
        .sl-btn-success:hover {
            background: #059669;
            border-color: #059669;
        }

        .sl-btn-sm {
            padding: 5px 12px;
            font-size: 12px;
            border-radius: var(--sl-radius-sm);
        }

        .sl-btn-lg {
            padding: 10px 24px;
            font-size: 15px;
            border-radius: var(--sl-radius);
        }

        .sl-btn-icon {
            width: 36px;
            height: 36px;
            padding: 0;
            border-radius: var(--sl-radius-sm);
        }

        /* ── Links ── */
        .sl-link {
            color: var(--sl-blue);
            text-decoration: none;
            font-weight: 500;
        }
        .sl-link:hover { text-decoration: underline; color: var(--sl-blue-hover); }

        /* ── Alerts ── */
        .sl-alert {
            padding: 12px 16px;
            border-radius: var(--sl-radius);
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 16px;
            border: 1px solid transparent;
        }

        .sl-alert-success {
            background: var(--sl-success-light);
            border-color: #A7F3D0;
            color: #065F46;
        }
        .sl-alert-error {
            background: var(--sl-danger-light);
            border-color: #FECACA;
            color: #991B1B;
        }
        .sl-alert-warning {
            background: var(--sl-warning-light);
            border-color: #FDE68A;
            color: #92400E;
        }
        .sl-alert-info {
            background: var(--sl-info-light);
            border-color: #BFDBFE;
            color: #1E40AF;
        }

        .sl-alert i { font-size: 16px; flex-shrink: 0; margin-top: 1px; }

        /* ── Badges ── */
        .sl-badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            line-height: 1.4;
        }

        .sl-badge-success { background: var(--sl-success-light); color: #065F46; }
        .sl-badge-danger  { background: var(--sl-danger-light);  color: #991B1B; }
        .sl-badge-warning { background: var(--sl-warning-light); color: #92400E; }
        .sl-badge-info    { background: var(--sl-info-light);    color: #1E40AF; }
        .sl-badge-neutral { background: #F3F4F6; color: #374151; }

        /* ── Forms ── */
        .sl-form-group {
            margin-bottom: 16px;
        }

        .sl-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--sl-text);
            margin-bottom: 6px;
        }

        .sl-label-hint {
            font-weight: 400;
            color: var(--sl-text-muted);
            font-size: 12px;
        }

        .sl-input,
        .sl-select,
        .sl-textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid var(--sl-border);
            border-radius: var(--sl-radius-sm);
            font-size: 14px;
            font-family: var(--sl-font);
            color: var(--sl-text);
            background: var(--sl-surface);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .sl-input:focus,
        .sl-select:focus,
        .sl-textarea:focus {
            outline: none;
            border-color: var(--sl-blue);
            box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.1);
        }

        .sl-input::placeholder { color: var(--sl-text-muted); }

        .sl-input-group {
            display: flex;
            border-radius: var(--sl-radius-sm);
            overflow: hidden;
            border: 1px solid var(--sl-border);
        }

        .sl-input-group .sl-input {
            border: none;
            border-radius: 0;
            flex: 1;
        }

        .sl-input-group-text {
            padding: 9px 12px;
            background: var(--sl-bg);
            font-size: 13px;
            color: var(--sl-text-secondary);
            border-right: 1px solid var(--sl-border);
            white-space: nowrap;
        }

        .sl-hint {
            font-size: 12px;
            color: var(--sl-text-muted);
            margin-top: 4px;
        }

        .sl-hint-warning { color: #92400E; }

        /* ── Form Check / Switch ── */
        .sl-check-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .sl-check-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 14px;
            background: var(--sl-bg);
            border-radius: var(--sl-radius-sm);
            border: 1px solid var(--sl-border-light);
        }

        .sl-check-item input[type="checkbox"] {
            margin-top: 2px;
            width: 16px;
            height: 16px;
            accent-color: var(--sl-blue);
            flex-shrink: 0;
        }

        .sl-check-label {
            font-size: 13px;
            font-weight: 500;
            color: var(--sl-text);
        }

        .sl-check-label small {
            display: block;
            font-weight: 400;
            color: var(--sl-text-muted);
            margin-top: 2px;
        }

        /* ── Tables ── */
        .sl-table-wrap {
            overflow-x: auto;
        }

        .sl-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .sl-table thead th {
            padding: 10px 14px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--sl-text-muted);
            border-bottom: 1px solid var(--sl-border);
            background: var(--sl-bg);
            white-space: nowrap;
        }

        .sl-table tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid var(--sl-border-light);
            color: var(--sl-text);
            vertical-align: middle;
        }

        .sl-table tbody tr:hover {
            background: var(--sl-blue-lighter);
        }

        .sl-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* ── Dividers ── */
        .sl-divider {
            border: none;
            border-top: 1px solid var(--sl-border);
            margin: 20px 0;
        }

        .sl-section-title {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--sl-text-muted);
            margin: 24px 0 12px 0;
        }

        /* ── Grid Layout ── */
        .sl-row {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
        }

        .sl-col { flex: 1; min-width: 240px; }
        .sl-col-4 { flex: 0 0 calc(33.333% - 12px); min-width: 240px; }
        .sl-col-6 { flex: 0 0 calc(50% - 8px); min-width: 240px; }
        .sl-col-8 { flex: 0 0 calc(66.666% - 6px); min-width: 300px; }

        /* ── Stat Card ── */
        .sl-stat {
            padding: 16px 20px;
            background: var(--sl-surface);
            border: 1px solid var(--sl-border);
            border-radius: var(--sl-radius);
        }

        .sl-stat-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--sl-text-muted);
            margin-bottom: 4px;
        }

        .sl-stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--sl-text);
            letter-spacing: -0.5px;
        }

        /* ── Help / Info Blocks ── */
        .sl-info-block {
            padding: 14px 18px;
            background: var(--sl-blue-lighter);
            border-left: 3px solid var(--sl-blue);
            border-radius: 0 var(--sl-radius-sm) var(--sl-radius-sm) 0;
            font-size: 13px;
            color: var(--sl-text);
        }

        .sl-info-block i { color: var(--sl-blue); }

        .sl-empty-state {
            text-align: center;
            padding: 48px 20px;
            color: var(--sl-text-muted);
        }

        .sl-empty-state i {
            font-size: 40px;
            color: #D1D5DB;
            display: block;
            margin-bottom: 12px;
        }

        .sl-empty-state h4 {
            margin: 0 0 6px 0;
            font-size: 16px;
            font-weight: 600;
            color: var(--sl-text);
        }

        /* ── Toolbar ── */
        .sl-toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .sl-toolbar-spacer { flex: 1; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .sl-topbar {
                padding: 0 16px;
                height: auto;
                flex-wrap: wrap;
                padding-top: 10px;
                padding-bottom: 10px;
            }

            .sl-topbar-nav {
                order: 3;
                width: 100%;
                overflow-x: auto;
                padding-top: 8px;
                gap: 0;
            }

            .sl-topbar-nav a { padding: 6px 10px; font-size: 12px; }

            .sl-col-4, .sl-col-6, .sl-col-8 {
                flex: 0 0 100%;
                min-width: 100%;
            }

            .sl-content, .sl-page-header {
                padding-left: 16px;
                padding-right: 16px;
            }
        }

        /* ── Animations ── */
        @keyframes slFadeIn {
            from { opacity: 0; transform: translateY(-4px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .sl-animate-in {
            animation: slFadeIn 0.2s ease;
        }

        /* ── Page Loader ── */
        .sl-loader-overlay {
            position: fixed;
            inset: 0;
            background: var(--sl-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .sl-loader-overlay.is-hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .sl-loader {
            text-align: center;
        }

        .sl-loader-spinner {
            width: 40px;
            height: 40px;
            border: 3px solid #E5E7EB;
            border-top-color: var(--sl-blue);
            border-radius: 50%;
            animation: slSpin 0.7s linear infinite;
            margin: 0 auto 16px;
        }

        .sl-loader-logo {
            width: 48px;
            height: 48px;
            background: var(--sl-blue);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            color: #fff;
            font-size: 22px;
            animation: slPulse 1.5s ease-in-out infinite;
        }

        .sl-loader-text {
            font-size: 13px;
            font-weight: 500;
            color: var(--sl-text-secondary);
        }

        @keyframes slSpin {
            to { transform: rotate(360deg); }
        }

        @keyframes slPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.08); }
        }

        /* ── Scrollbar — hidden (app runs inside Shopline iframe) ── */
        html { scrollbar-width: none; -ms-overflow-style: none; }
        ::-webkit-scrollbar { display: none; width: 0; height: 0; }
    </style>
    @stack('styles')
</head>
<body>

<!-- Page Loader -->
<div class="sl-loader-overlay" id="slLoader">
    <div class="sl-loader">
        <div class="sl-loader-logo"><i class="bi bi-lightning-charge-fill"></i></div>
        <div class="sl-loader-spinner"></div>
        <p class="sl-loader-text">Loading Quick B2B...</p>
    </div>
</div>

<div class="sl-app">

    <!-- Top Bar -->
    <header class="sl-topbar">
        <!-- <a href="{{ shop_route('dashboard') }}" class="sl-topbar-brand">
            <span class="sl-logo"><i class="bi bi-lightning-charge-fill"></i></span>
            Quick B2B
        </a> -->

        <nav class="sl-topbar-nav">
            <a href="{{ shop_route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ shop_route('settings.index') }}" class="{{ request()->routeIs('settings.index') ? 'active' : '' }}">
                <i class="bi bi-sliders"></i> Settings
            </a>
            <a href="{{ shop_route('help') }}" class="{{ request()->routeIs('help') ? 'active' : '' }}">
                <i class="bi bi-question-circle"></i> Help
            </a>
        </nav>

        <div class="sl-topbar-meta">
            <span class="sl-store-badge">
                <i class="bi bi-shop"></i> {{ $shop->shop_name }}
            </span>
        </div>
    </header>

    <!-- Alert Container (session flashes) -->
    @if(session('success'))
        <div style="padding:16px 24px 0">
            <div class="sl-alert sl-alert-success sl-animate-in">
                <i class="bi bi-check-circle-fill"></i>
                <div>{!! session('success') !!}</div>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div style="padding:16px 24px 0">
            <div class="sl-alert sl-alert-error sl-animate-in">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>{!! session('error') !!}</div>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="sl-content">
        @yield('content')
    </main>

</div><!-- .sl-app -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/@shoplinedev/appbridge@1"></script>
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Initialize App Bridge — handles iframe auto-resize
    if (window.AppBridge) {
        window.appBridge = new AppBridge({ apiKey: '{{ config('shopline.app_key') }}' });
    }

    // Hide page loader when ready
    (function() {
        var loader = document.getElementById('slLoader');
        if (loader) {
            if (document.readyState === 'complete') {
                loader.classList.add('is-hidden');
            } else {
                window.addEventListener('load', function() {
                    setTimeout(function() {
                        loader.classList.add('is-hidden');
                    }, 200);
                });
            }
        }
    })();
</script>
@stack('scripts')
</body>
</html>

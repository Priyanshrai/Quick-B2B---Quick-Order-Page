<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quick B2B — SHOPLINE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --sl-blue: #1976D2;
            --sl-bg: #F5F7FA;
            --sl-surface: #FFFFFF;
            --sl-text: #1A1A1A;
            --sl-text-secondary: #6B7280;
            --sl-border: #E5E7EB;
            --sl-radius: 8px;
            --sl-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--sl-bg);
            color: var(--sl-text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .welcome-card {
            background: var(--sl-surface);
            border: 1px solid var(--sl-border);
            border-radius: var(--sl-radius);
            box-shadow: var(--sl-shadow);
            padding: 48px 40px;
            max-width: 480px;
            width: 100%;
            text-align: center;
        }

        .welcome-icon {
            width: 64px;
            height: 64px;
            background: var(--sl-blue);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            color: #fff;
            font-size: 28px;
        }

        .welcome-card h1 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.3px;
        }

        .welcome-card h3 {
            font-size: 16px;
            font-weight: 600;
            color: var(--sl-blue);
            margin-bottom: 20px;
        }

        .welcome-card p {
            font-size: 14px;
            color: var(--sl-text-secondary);
            line-height: 1.6;
        }

        .welcome-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: #ECFDF5;
            color: #065F46;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin: 16px 0;
        }

        .welcome-meta {
            background: var(--sl-bg);
            border-radius: var(--sl-radius);
            padding: 16px;
            margin: 20px 0;
            font-size: 13px;
            text-align: left;
        }

        .welcome-meta .meta-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
        }

        .welcome-meta .meta-label {
            color: var(--sl-text-secondary);
            font-weight: 500;
        }

        .welcome-meta .meta-value {
            font-weight: 600;
            color: var(--sl-text);
        }

        .welcome-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 24px;
            background: var(--sl-blue);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.15s;
        }

        .welcome-btn:hover {
            background: #1565C0;
            color: #fff;
        }

        .welcome-footer {
            font-size: 12px;
            color: var(--sl-text-secondary);
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="welcome-card">
        @if(isset($shop))
            <div class="welcome-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <h1>Welcome!</h1>
            <h3>{{ $shop->shop_name }}</h3>

            <div class="welcome-status">
                <i class="bi bi-check-circle-fill"></i> App successfully installed and authenticated
            </div>

            <div class="welcome-meta">
                <div class="meta-row">
                    <span class="meta-label">Shop Handle</span>
                    <span class="meta-value">{{ $shop->handle }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Shop ID</span>
                    <span class="meta-value">{{ $shop->id }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Language</span>
                    <span class="meta-value">{{ $shop->lang }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">Status</span>
                    <span class="meta-value" style="color:#065F46">Active</span>
                </div>
            </div>

            <a href="{{ shop_route('help') }}" class="welcome-btn">
                <i class="bi bi-info-circle"></i> Learn More
            </a>

            <p class="welcome-footer">
                Multi-tenant SHOPLINE embedded app using handle-based authentication.
            </p>
        @else
            <div class="welcome-icon">
                <i class="bi bi-box-seam"></i>
            </div>

            <h1>Quick B2B</h1>
            <p style="margin-bottom:20px">A SHOPLINE embedded application for bulk ordering.</p>

            <div style="padding:12px 16px;background:#EFF6FF;border-radius:6px;color:#1E40AF;font-size:13px;margin-bottom:16px">
                <i class="bi bi-info-circle"></i> Please install this app from your SHOPLINE admin panel.
            </div>

            <p class="welcome-footer">
                Visit your SHOPLINE store → <strong>Apps</strong> → Install this app
            </p>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

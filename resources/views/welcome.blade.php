<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shopline App</title>

    <!-- Prevent theme flash on page load -->
    <script>
        (function() {
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* Theme Variables */
        html[data-theme="light"] {
            --bg-color: #F1F5F9;
            --card-bg: #FFFFFF;
            --text-primary: #0A0E27;
            --text-muted: #64748B;
            --accent-neon: #00D4E0;
            --accent-purple: #8B5CF6;
            --border-color: #E2E8F0;
            --success-color: #00C878;
        }

        html[data-theme="dark"] {
            --bg-color: #0F172A;
            --card-bg: #0A0E27;
            --text-primary: #FFFFFF;
            --text-muted: #94A3B8;
            --accent-neon: #00F5FF;
            --accent-purple: #8B5CF6;
            --border-color: #1E293B;
            --success-color: #00FF88;
        }

        body {
            background: var(--bg-color) !important;
            color: var(--text-primary);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .card {
            background: var(--card-bg) !important;
            color: var(--text-primary);
            border: 1px solid var(--border-color) !important;
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        .text-primary {
            color: var(--accent-neon) !important;
        }

        .text-success {
            color: var(--success-color) !important;
        }

        .btn-primary {
            background: var(--accent-neon) !important;
            border-color: var(--accent-neon) !important;
            color: var(--card-bg) !important;
        }

        .btn-primary:hover {
            background: var(--accent-purple) !important;
            border-color: var(--accent-purple) !important;
        }

        .alert-success {
            background: rgba(0, 200, 120, 0.1) !important;
            border-color: var(--success-color) !important;
            color: var(--text-primary) !important;
        }

        .alert-info {
            background: rgba(0, 212, 224, 0.1) !important;
            border-color: var(--accent-neon) !important;
            color: var(--text-primary) !important;
        }

        .badge.bg-success {
            background: var(--success-color) !important;
            color: #0A0E27 !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row min-vh-100 align-items-center justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        @if(isset($shop))
                            <div class="mb-4">
                                <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                            </div>

                            <h1 class="display-5 mb-3">Welcome!</h1>
                            <h3 class="text-primary mb-4">{{ $shop->shop_name }}</h3>

                            <p class="text-muted mb-4">
                                <i class="bi bi-shop"></i> {{ $shop->handle }}
                            </p>

                            <div class="alert alert-success">
                                <i class="bi bi-check-circle"></i> App successfully installed and authenticated!
                            </div>

                            <div class="mt-4">
                                <p class="text-muted small">
                                    <strong>Shop ID:</strong> {{ $shop->id }}<br>
                                    <strong>Language:</strong> {{ $shop->lang }}<br>
                                    <strong>Status:</strong> <span class="badge bg-success">Active</span>
                                </p>
                            </div>

                            <div class="mt-4">
                                <a href="{{ shop_route('help') }}" class="btn btn-primary btn-lg">
                                    <i class="bi bi-info-circle"></i> Learn More
                                </a>
                            </div>

                            <p class="text-muted small mt-4">
                                This is a multi-tenant SHOPLINE embedded app using handle-based authentication.
                            </p>
                        @else
                            <div class="mb-4">
                                <i class="bi bi-box-seam text-primary" style="font-size: 4rem;"></i>
                            </div>

                            <h1 class="display-5 mb-3">Shopline App</h1>
                            <p class="lead text-muted mb-4">
                                A SHOPLINE embedded application
                            </p>

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Please install this app from your SHOPLINE admin panel.
                            </div>

                            <p class="text-muted small mt-4">
                                Visit your SHOPLINE store → Apps → Install this app
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

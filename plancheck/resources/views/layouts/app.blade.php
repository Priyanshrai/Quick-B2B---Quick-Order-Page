<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Magic Order Cancellation')</title>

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
        /* 2025 Professional Aesthetic - Sharp, Clean, Minimalist */
        /* Light Theme - Default */
        html[data-theme="light"] {
            --primary-dark: #FFFFFF;
            --secondary-dark: #F8F9FA;
            --accent-neon: #00D4E0;
            --accent-purple: #8B5CF6;
            --text-primary: #0A0E27;
            --text-secondary: #64748B;
            --border-color: #E2E8F0;
            --success-neon: #00C878;
            --danger-neon: #E63946;
            --warning-neon: #F59E0B;
            --body-bg: #F1F5F9;
            --card-bg: rgba(255, 255, 255, 0.95);
            --card-hover-shadow: rgba(0, 212, 224, 0.15);
            --table-hover-bg: rgba(0, 212, 224, 0.05);
            --navbar-bg: #FFFFFF;
            --navbar-shadow: rgba(0, 212, 224, 0.1);
            --input-bg: #FFFFFF;
            --input-focus-bg: #F8F9FA;
            --scrollbar-track: #F1F5F9;
            --modal-backdrop: rgba(0, 0, 0, 0.5);
        }

        /* Dark Theme */
        html[data-theme="dark"] {
            --primary-dark: #0A0E27;
            --secondary-dark: #151934;
            --accent-neon: #00F5FF;
            --accent-purple: #8B5CF6;
            --text-primary: #FFFFFF;
            --text-secondary: #94A3B8;
            --border-color: #1E293B;
            --success-neon: #00FF88;
            --danger-neon: #FF0055;
            --warning-neon: #FFD700;
            --body-bg: #0F172A;
            --card-bg: rgba(15, 23, 42, 0.8);
            --card-hover-shadow: rgba(0, 245, 255, 0.2);
            --table-hover-bg: rgba(0, 245, 255, 0.05);
            --navbar-bg: #0A0E27;
            --navbar-shadow: rgba(0, 245, 255, 0.1);
            --input-bg: #151934;
            --input-focus-bg: #0A0E27;
            --scrollbar-track: #0A0E27;
            --modal-backdrop: rgba(0, 0, 0, 0.7);
        }

        /* Smooth theme transitions */
        * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--body-bg);
            min-height: 100vh;
            color: var(--text-primary);
        }

        /* Sharp Navbar - Theme Aware */
        .navbar {
            background: var(--navbar-bg) !important;
            border-bottom: 2px solid var(--accent-neon);
            box-shadow: 0 4px 20px var(--navbar-shadow);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            letter-spacing: -0.5px;
            color: var(--text-primary) !important;
        }

        .navbar-brand i {
            color: var(--accent-neon);
            font-size: 1.4rem;
            vertical-align: middle;
        }

        .nav-link {
            font-weight: 500;
            letter-spacing: 0;
            transition: all 0.2s ease;
            position: relative;
            padding: 0.5rem 1rem !important;
            margin: 0 0.25rem;
            border-radius: 0;
            color: var(--text-secondary) !important;
        }

        .nav-link:hover {
            color: var(--accent-neon) !important;
            background-color: transparent;
        }

        .nav-link.active {
            font-weight: 600;
            color: var(--accent-neon) !important;
            background-color: transparent;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--accent-neon);
            box-shadow: 0 0 10px var(--accent-neon);
        }

        .navbar-text {
            background-color: var(--secondary-dark);
            padding: 0.5rem 1rem;
            border-radius: 0;
            border-left: 2px solid var(--accent-purple);
            font-weight: 600;
            letter-spacing: 0;
            color: var(--text-primary);
        }

        /* Sharp Alert Styles */
        .alert {
            border: none;
            border-radius: 0;
            border-left: 3px solid;
            font-weight: 500;
            padding: 1rem 1.5rem;
            animation: slideIn 0.3s ease;
            background: var(--secondary-dark);
        }

        .alert-success {
            border-left-color: var(--success-neon);
            color: var(--text-primary);
        }

        .alert-danger {
            border-left-color: var(--danger-neon);
            color: var(--text-primary);
        }

        .alert-warning {
            border-left-color: var(--warning-neon);
            color: var(--text-primary);
        }

        .alert-info {
            border-left-color: var(--accent-neon);
            color: var(--text-primary);
        }

        .alert .btn-close {
            filter: brightness(0) invert(1);
        }

        /* Sharp Card Styles - Theme Aware Glassmorphism */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 0;
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .card:hover {
            border-color: var(--accent-neon);
            box-shadow: 0 0 20px var(--card-hover-shadow);
        }

        .card-header {
            border-bottom: 1px solid var(--border-color);
            font-weight: 600;
            letter-spacing: 0.5px;
            background: var(--secondary-dark) !important;
            color: var(--text-primary);
            text-transform: uppercase;
            font-size: 0.875rem;
        }

        .card-body {
            background: var(--primary-dark) !important;
            color: var(--text-primary);
        }

        .card-footer {
            background: var(--secondary-dark) !important;
            color: var(--text-primary);
            border-top: 1px solid var(--border-color);
        }

        .shadow-sm {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2) !important;
        }

        .shadow-lg {
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3) !important;
        }

        /* Sharp Button Styles */
        .btn {
            font-weight: 600;
            letter-spacing: 0.5px;
            border-radius: 0;
            padding: 0.625rem 1.5rem;
            transition: all 0.2s ease;
            border: 1px solid;
            text-transform: uppercase;
            font-size: 0.875rem;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 0 15px currentColor;
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-primary {
            background: transparent;
            border-color: var(--accent-neon);
            color: var(--accent-neon);
        }

        .btn-primary:hover {
            background: var(--accent-neon);
            color: var(--primary-dark);
        }

        .btn-success {
            background: transparent;
            border-color: var(--success-neon);
            color: var(--success-neon);
        }

        .btn-success:hover {
            background: var(--success-neon);
            color: var(--primary-dark);
        }

        .btn-danger {
            background: transparent;
            border-color: var(--danger-neon);
            color: var(--danger-neon);
        }

        .btn-danger:hover {
            background: var(--danger-neon);
            color: var(--primary-dark);
        }

        .btn-outline-secondary {
            background: transparent;
            border-color: var(--text-secondary);
            color: var(--text-secondary);
        }

        /* Modern Badge Styles */
        .badge {
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 0.4rem 0.75rem;
            border-radius: 0;
            text-transform: uppercase;
            font-size: 0.75rem;
        }

        .bg-success {
            background-color: var(--success-neon) !important;
            color: var(--primary-dark) !important;
        }

        .bg-danger {
            background-color: var(--danger-neon) !important;
            color: white !important;
        }

        .bg-warning {
            background-color: var(--warning-neon) !important;
            color: var(--primary-dark) !important;
        }

        .bg-info {
            background-color: var(--accent-neon) !important;
            color: var(--primary-dark) !important;
        }

        .bg-primary {
            background-color: var(--accent-purple) !important;
            color: white !important;
        }

        /* Sharp Form Controls */
        .form-control, .form-select {
            border-radius: 0;
            border: 1px solid var(--border-color);
            padding: 0.75rem 1rem;
            font-weight: 500;
            transition: all 0.2s ease;
            background: var(--input-bg);
            color: var(--text-primary);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent-neon);
            box-shadow: 0 0 0 2px rgba(0, 245, 255, 0.1);
            background: var(--input-focus-bg);
        }

        .form-label {
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            font-size: 0.75rem;
        }

        /* Sharp Table Styles */
        .table {
            font-size: 0.9rem;
            color: var(--text-primary);
            background: var(--primary-dark);
        }

        .table thead th {
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 0.75rem;
            border-bottom: 2px solid var(--accent-neon);
            padding: 1rem 0.75rem;
            background: var(--secondary-dark) !important;
            color: var(--text-secondary);
        }

        .table tbody td {
            vertical-align: middle;
            padding: 1rem 0.75rem;
            border-bottom: 1px solid var(--border-color);
            background: var(--primary-dark) !important;
            color: var(--text-primary);
        }

        .table tbody tr {
            background: var(--primary-dark) !important;
        }

        .table-hover tbody tr {
            transition: all 0.2s ease;
        }

        .table-hover tbody tr:hover {
            background-color: var(--table-hover-bg) !important;
            border-left: 2px solid var(--accent-neon);
        }

        /* Sharp Pagination */
        .pagination {
            gap: 0.5rem;
        }

        .page-link {
            border-radius: 0;
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            font-weight: 600;
            transition: all 0.2s ease;
            margin: 0;
            background: var(--secondary-dark);
        }

        .page-link:hover {
            background-color: var(--accent-neon);
            border-color: var(--accent-neon);
            color: var(--primary-dark);
        }

        .page-item.active .page-link {
            background-color: var(--accent-neon);
            border-color: var(--accent-neon);
            color: var(--primary-dark);
        }

        .page-item.disabled .page-link {
            background-color: var(--secondary-dark);
            border-color: var(--border-color);
            color: var(--border-color);
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Utility Classes */
        .fw-semibold {
            font-weight: 600 !important;
        }

        .text-muted {
            color: var(--text-secondary) !important;
        }

        .text-white {
            color: var(--text-primary) !important;
        }

        .bg-light {
            background-color: var(--secondary-dark) !important;
        }

        .bg-white {
            background-color: var(--primary-dark) !important;
        }

        .bg-dark {
            background-color: var(--primary-dark) !important;
        }

        .border {
            border-color: var(--border-color) !important;
        }

        /* Override Bootstrap container backgrounds */
        .container, .container-fluid {
            background: transparent !important;
        }

        /* Ensure all text is visible */
        p, span, div, td, th, li, a {
            color: inherit;
        }

        /* Bootstrap Collapse/Accordion */
        .collapse, .collapsing {
            background: transparent !important;
        }

        /* List groups */
        .list-group-item {
            background-color: var(--secondary-dark) !important;
            border-color: var(--border-color) !important;
            color: var(--text-primary) !important;
        }

        .list-group-item:hover {
            background-color: rgba(0, 245, 255, 0.05) !important;
        }

        /* Modals */
        .modal-content {
            background-color: var(--primary-dark) !important;
            border: 1px solid var(--border-color);
            color: var(--text-primary);
        }

        .modal-header, .modal-footer {
            background-color: var(--secondary-dark) !important;
            border-color: var(--border-color) !important;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--scrollbar-track);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--accent-neon);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-purple);
        }

        /* Theme Toggle Button */
        .theme-toggle {
            background: transparent;
            border: 1px solid var(--accent-neon);
            color: var(--accent-neon);
            padding: 0.5rem 0.75rem;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 1.2rem;
            line-height: 1;
            margin-left: 1rem;
        }

        .theme-toggle:hover {
            background: var(--accent-neon);
            color: var(--primary-dark);
            box-shadow: 0 0 15px var(--accent-neon);
            transform: rotate(180deg);
        }

        .theme-toggle i {
            display: inline-block;
            transition: transform 0.3s ease;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ shop_route('dashboard') }}">
                <i class="bi bi-x-circle"></i> Magic Order Cancellation
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ shop_route('dashboard') }}">
                            <i class="bi bi-house"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('settings') ? 'active' : '' }}" href="{{ shop_route('settings') }}">
                            <i class="bi bi-gear"></i> Settings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('design') ? 'active' : '' }}" href="{{ shop_route('design') }}">
                            <i class="bi bi-palette"></i> Design
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('faq') ? 'active' : '' }}" href="{{ shop_route('faq') }}">
                            <i class="bi bi-question-circle"></i> FAQ
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center">
                    <button id="themeToggle" class="theme-toggle" aria-label="Toggle theme">
                        <i class="bi bi-sun-fill"></i>
                    </button>
                    <div class="navbar-text text-white">
                        <i class="bi bi-shop"></i> {{ $shop->shop_name }}
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Alert Container -->
    <div class="container-fluid mt-3">
        <div id="alertContainer"></div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="container-fluid py-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // CSRF Token setup for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Theme Switcher
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;
        const themeIcon = themeToggle.querySelector('i');

        // Set initial icon based on current theme
        function updateThemeIcon(theme) {
            if (theme === 'dark') {
                themeIcon.className = 'bi bi-moon-fill';
            } else {
                themeIcon.className = 'bi bi-sun-fill';
            }
        }

        // Initialize icon on page load
        const currentTheme = html.getAttribute('data-theme');
        updateThemeIcon(currentTheme);

        // Toggle theme on button click
        themeToggle.addEventListener('click', function() {
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';

            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });

        // Enhanced alert function with modern styling
        function showAlert(message, type = 'success') {
            const alertContainer = document.getElementById('alertContainer');
            const alert = document.createElement('div');

            const icons = {
                success: 'bi-check-circle-fill',
                danger: 'bi-exclamation-triangle-fill',
                warning: 'bi-exclamation-triangle-fill',
                info: 'bi-info-circle-fill'
            };

            const titles = {
                success: 'Success!',
                danger: 'Error!',
                warning: 'Warning!',
                info: 'Info!'
            };

            alert.className = `alert alert-${type} alert-dismissible fade show shadow-sm`;
            alert.style.animation = 'slideInDown 0.3s ease';
            alert.innerHTML = `
                <i class="bi ${icons[type]} me-2"></i>
                <strong>${titles[type]}</strong> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            alertContainer.appendChild(alert);

            // Auto dismiss after 5 seconds
            setTimeout(() => {
                alert.classList.remove('show');
                setTimeout(() => alert.remove(), 300);
            }, 5000);
        }
    </script>

    @stack('scripts')
</body>
</html>

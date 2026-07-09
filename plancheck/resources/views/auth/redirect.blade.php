<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to Authorization...</title>

    <!-- Prevent theme flash on page load -->
    <script>
        (function() {
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>

    <script src="https://unpkg.com/@shoplinedev/appbridge@1"></script>
    <style>
        /* Theme Variables */
        html[data-theme="light"] {
            --bg-color: #F1F5F9;
            --text-color: #0A0E27;
            --text-muted: #64748B;
            --spinner-bg: #E2E8F0;
            --spinner-color: #00D4E0;
        }

        html[data-theme="dark"] {
            --bg-color: #0F172A;
            --text-color: #FFFFFF;
            --text-muted: #94A3B8;
            --spinner-bg: #1E293B;
            --spinner-color: #00F5FF;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            background: var(--bg-color);
            color: var(--text-color);
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        .loading-container {
            text-align: center;
        }
        .spinner {
            border: 3px solid var(--spinner-bg);
            border-top: 3px solid var(--spinner-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .message {
            color: var(--text-muted);
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="loading-container">
        <div class="spinner"></div>
        <p class="message">Redirecting to authorization page...</p>
    </div>

    <script>
        const authUrl = '{!! $authUrl !!}';

        try {
            if (window.top) {
                window.top.location.href = authUrl;
            } else {
                window.location.href = authUrl;
            }
        } catch (error) {
            window.location.href = authUrl;
        }
    </script>
</body>
</html>

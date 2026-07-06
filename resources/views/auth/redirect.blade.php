<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting… — Quick B2B</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --sl-blue: #1976D2;
            --sl-bg: #F5F7FA;
            --sl-text: #1A1A1A;
            --sl-text-muted: #6B7280;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: var(--sl-bg);
            color: var(--sl-text);
        }

        .loading-container {
            text-align: center;
            padding: 40px;
        }

        .spinner {
            width: 44px;
            height: 44px;
            border: 3px solid #E5E7EB;
            border-top: 3px solid var(--sl-blue);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .message {
            color: var(--sl-text-muted);
            font-size: 15px;
            font-weight: 500;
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

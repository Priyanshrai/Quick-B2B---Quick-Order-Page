@php
    $reason = $reason ?? 'unavailable';

    $messages = [
        'unavailable' => [
            'icon'  => '📋',
            'title' => 'Quick Order Not Available',
            'text'  => "This store's Quick Order page is currently unavailable. The app may have been uninstalled or is not yet set up.",
        ],
        'plan_inactive' => [
            'icon'  => '⏳',
            'title' => 'Quick Order Temporarily Unavailable',
            'text'  => 'The Quick Order plan for this store is not active. Please contact the store owner.',
        ],
    ];

    $msg = $messages[$reason] ?? $messages['unavailable'];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Order — Not Available</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #F5F7FA;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 24px;
        }
        .inactive-card {
            background: #fff;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            padding: 48px 40px;
            max-width: 450px;
            width: 100%;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        .inactive-icon {
            font-size: 48px;
            margin-bottom: 16px;
            color: #9CA3AF;
        }
        .inactive-card h4 { font-size: 18px; font-weight: 700; margin-bottom: 8px; color: #1A1A1A; }
        .inactive-card p { font-size: 14px; color: #6B7280; line-height: 1.6; }
    </style>
</head>
<body>
<div class="inactive-card">
    <div class="inactive-icon">{{ $msg['icon'] }}</div>
    <h4>{{ $msg['title'] }}</h4>
    <p>{{ $msg['text'] }}</p>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Completing Subscription...</title>
    <meta http-equiv="refresh" content="1;url={{ $redirectUrl }}">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f8fafc;
            color: #0f172a;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 28px 32px;
            text-align: center;
            max-width: 380px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
        }
        .spinner {
            width: 34px;
            height: 34px;
            margin: 0 auto 16px;
            border: 3px solid #e2e8f0;
            border-top-color: #2563eb;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        p {
            margin: 0 0 12px;
            font-size: 15px;
            color: #475569;
        }
        a {
            color: #2563eb;
            font-size: 14px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="spinner" aria-hidden="true"></div>
        <p>Completing your subscription, please wait...</p>
        <a href="{{ $redirectUrl }}">Click here if you are not redirected automatically</a>
    </div>
    <script>
        (function () {
            var targetUrl = @json($redirectUrl);
            try {
                if (window.top && window.top !== window) {
                    window.top.location.replace(targetUrl);
                    return;
                }
            } catch (e) {
                // Fall back to current window if cross-origin top access is blocked.
            }
            window.location.replace(targetUrl);
        })();
    </script>
</body>
</html>

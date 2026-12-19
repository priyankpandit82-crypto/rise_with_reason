<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Forget Password | {{ config('detailsApp.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('logo/favicon/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('logo/favicon/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('logo/favicon/apple-touch-icon.png') }}" />
    <link rel="manifest" href="{{ asset('logo/favicon/site.webmanifest') }}" />

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('adm_assets/assets/plugins/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adm_assets/assets/plugins/fontawesome-free/css/all.min.css') }}">
    <style>
        :root {
            --rwr-bg: #070b12;
            --rwr-card: rgba(15, 23, 36, 0.92);
            --rwr-border: rgba(212, 175, 55, 0.24);
            --rwr-gold: #e5b84b;
            --rwr-teal: #10b981;
            --rwr-text: #f3f4f6;
            --rwr-muted: #9ca3af;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--rwr-bg);
            color: var(--rwr-text);
            overflow-x: hidden;
        }

        .admin-auth-bg {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
            background:
                radial-gradient(circle at 18% 20%, rgba(229, 184, 75, 0.14), transparent 42%),
                radial-gradient(circle at 82% 80%, rgba(16, 185, 129, 0.14), transparent 45%),
                linear-gradient(145deg, #06090f 0%, #0d1522 55%, #070b12 100%);
        }

        .admin-auth-card {
            width: 100%;
            max-width: 430px;
            background: var(--rwr-card);
            border: 1px solid var(--rwr-border);
            border-radius: 20px;
            padding: 32px 30px 28px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55), 0 0 0 1px rgba(255, 255, 255, 0.03) inset;
            backdrop-filter: blur(18px);
        }

        .admin-logo-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 24px;
        }

        .admin-logo-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #090d15;
            padding: 10px 20px;
            border-radius: 14px;
            border: 1px solid rgba(229, 184, 75, 0.35);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
            margin-bottom: 14px;
        }

        .admin-logo-badge img {
            max-height: 64px;
            width: auto;
            display: block;
        }

        .admin-auth-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 4px;
            letter-spacing: -0.02em;
        }

        .admin-auth-subtitle {
            font-size: 0.875rem;
            color: var(--rwr-muted);
            margin: 0;
        }

        .info-note-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(229, 184, 75, 0.08);
            border: 1px solid rgba(229, 184, 75, 0.25);
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 0.84rem;
            color: #fde68a;
            margin-bottom: 20px;
        }

        .btn-signin-primary {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #e5b84b 0%, #c89422 100%);
            color: #0b0f17;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.2s ease;
            box-shadow: 0 10px 24px rgba(229, 184, 75, 0.25);
        }

        .btn-signin-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(229, 184, 75, 0.34);
        }

        .alert-dark-success {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #a7f3d0;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 0.85rem;
            margin-bottom: 16px;
        }

        .back-login-wrap {
            text-align: center;
            margin-top: 18px;
        }

        .back-login-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.86rem;
            font-weight: 600;
            color: var(--rwr-gold);
            text-decoration: none;
            transition: color 0.2s;
        }

        .back-login-link:hover {
            color: #f7d373;
            text-decoration: none;
        }

        @media (max-width: 480px) {
            .admin-auth-card {
                padding: 24px 18px 22px;
            }
        }
    </style>
</head>

<body>
    <div class="admin-auth-bg">
        <div class="admin-auth-card">
            <div class="admin-logo-wrap">
                <a href="{{ url('/admin') }}" class="admin-logo-badge">
                    <img src="{{ asset('logo/logo.png') }}" alt="{{ config('detailsApp.name') }}">
                </a>
                <h1 class="admin-auth-title">Forgot Password?</h1>
                <p class="admin-auth-subtitle">Recover your RiseWithReason Admin credentials.</p>
            </div>

            @if (session()->has('succMsg'))
                <div class="alert-dark-success">{{ session('succMsg') }}</div>
            @endif

            <div class="info-note-box">
                <i class="fas fa-envelope-open-text" style="color: var(--rwr-gold);"></i>
                <span>Password will be sent to your registered email ID.</span>
            </div>

            <form method="POST" action="{{ route('retrivePassword') }}">
                @csrf
                <button type="submit" class="btn-signin-primary">
                    <i class="fas fa-key mr-2"></i> Retrieve Password
                </button>
            </form>

            <div class="back-login-wrap">
                <a class="back-login-link" href="{{ url('/admin') }}">
                    <i class="fas fa-arrow-left"></i> Back to Sign In
                </a>
            </div>
        </div>
    </div>

    <script src="{{ asset('adm_assets/assets/src/js/vendor/jquery-3.3.1.min.js') }}"></script>
</body>

</html>

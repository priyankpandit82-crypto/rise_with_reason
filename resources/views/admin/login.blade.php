<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Admin Login | {{ config('detailsApp.name') }}</title>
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
            --rwr-input-bg: rgba(9, 14, 23, 0.85);
            --rwr-input-border: rgba(148, 163, 184, 0.2);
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
            position: relative;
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

        .form-label-dark {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 6px;
            letter-spacing: 0.02em;
        }

        .input-icon-wrap {
            position: relative;
        }

        .input-icon-wrap .field-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--rwr-muted);
            font-size: 0.9rem;
            pointer-events: none;
        }

        .admin-input {
            width: 100%;
            height: 46px;
            background: var(--rwr-input-bg);
            border: 1px solid var(--rwr-input-border);
            border-radius: 12px;
            color: #ffffff;
            padding: 0 14px 0 40px;
            font-size: 0.92rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .admin-input::placeholder {
            color: #64748b;
        }

        .admin-input:focus {
            outline: none;
            background: rgba(9, 14, 23, 0.98);
            border-color: var(--rwr-gold);
            box-shadow: 0 0 0 3px rgba(229, 184, 75, 0.16);
            color: #ffffff;
        }

        .otp-row {
            display: flex;
            gap: 10px;
            align-items: stretch;
        }

        .otp-row .input-icon-wrap {
            flex: 1;
        }

        .btn-send-otp {
            height: 46px;
            padding: 0 16px;
            border-radius: 12px;
            border: 1px solid rgba(229, 184, 75, 0.45);
            background: rgba(229, 184, 75, 0.12);
            color: var(--rwr-gold);
            font-size: 0.82rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-send-otp:hover {
            background: rgba(229, 184, 75, 0.22);
            color: #f7d373;
            text-decoration: none;
        }

        .password-toggle-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--rwr-muted);
            cursor: pointer;
            padding: 4px;
        }

        .password-toggle-btn:hover {
            color: #ffffff;
        }

        .auto-captcha-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(16, 185, 129, 0.08);
            border: 1px solid rgba(16, 185, 129, 0.28);
            border-radius: 12px;
            padding: 11px 14px;
            font-size: 0.85rem;
        }

        .auto-captcha-left {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #d1fae5;
            font-weight: 500;
        }

        .auto-captcha-badge {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: rgba(16, 185, 129, 0.2);
            color: var(--rwr-teal);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
        }

        .auto-captcha-status {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--rwr-teal);
            background: rgba(16, 185, 129, 0.14);
            padding: 3px 9px;
            border-radius: 999px;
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

        .forgot-link {
            font-size: 0.82rem;
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.2s;
        }

        .forgot-link:hover {
            color: var(--rwr-gold);
            text-decoration: none;
        }

        .alert-dark-danger {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fca5a5;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 0.85rem;
            margin-bottom: 16px;
        }

        .alert-dark-info {
            background: rgba(229, 184, 75, 0.12);
            border: 1px solid rgba(229, 184, 75, 0.35);
            color: #fde68a;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 0.85rem;
            margin-bottom: 16px;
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
                <h1 class="admin-auth-title">Admin Portal</h1>
                <p class="admin-auth-subtitle">Welcome back! Sign in to manage RiseWithReason.</p>
            </div>

            @if (session()->has('OtpMsg'))
                <div class="alert-dark-info">{{ session('OtpMsg') }}</div>
            @endif

            @if (session()->has('admin_otp'))
                <div class="alert-dark-info">{{ session('admin_otp') }}</div>
            @endif

            @if (session()->has('loginmsg'))
                <div class="alert-dark-danger">{{ session('loginmsg') }}</div>
            @endif

            <form method="POST" action="{{ route('adminLogin') }}">
                @csrf

                <div class="form-group mb-3">
                    <label class="form-label-dark">One-Time Password (OTP)</label>
                    <div class="otp-row">
                        <div class="input-icon-wrap">
                            <i class="fas fa-shield-alt field-icon"></i>
                            <input type="text" class="admin-input" name="otp" placeholder="Enter OTP"
                                onkeypress="return event.charCode >= 48 && event.charCode <= 57" required>
                        </div>
                        <a href="{{ url('/send-admin-otp') }}" class="btn-send-otp">
                            <i class="fas fa-paper-plane"></i> Send OTP
                        </a>
                    </div>
                    @error('otp')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="email" class="form-label-dark">Email Address</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-envelope field-icon"></i>
                        <input id="email" type="email" placeholder="admin@example.com"
                            class="admin-input @error('email') is-invalid @enderror" name="email"
                            value="{{ old('email') }}" required autocomplete="email" autofocus>
                    </div>
                    @error('email')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="password" class="form-label-dark mb-0">Password</label>
                        <a class="forgot-link" href="{{ url('/forget-password') }}">Forgot Password?</a>
                    </div>
                    <div class="input-icon-wrap">
                        <i class="fas fa-lock field-icon"></i>
                        <input id="password" type="password" placeholder="Enter Password"
                            class="admin-input pr-5 @error('password') is-invalid @enderror" name="password"
                            value="1234" required>
                        <button type="button" class="password-toggle-btn" id="toggleAdminPass"
                            aria-label="Toggle password visibility">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group mb-4">
                    <label for="login-captcha" class="form-label-dark">Security Captcha</label>
                    <div class="otp-row">
                        <div class="input-icon-wrap d-flex align-items-center" style="flex: 1;">
                            <span style="position: absolute; left: 12px; color: var(--rwr-gold); font-weight: 700; font-size: 0.9rem; pointer-events: none;">
                                {{ session('admin_str1') }} + {{ session('admin_str2') }} =
                            </span>
                            <input type="text"
                                class="admin-input @error('login-captcha') is-invalid @enderror"
                                style="padding-left: 84px;"
                                name="login-captcha" id="login-captcha"
                                placeholder="Answer"
                                onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                required>
                        </div>
                        <button type="button" id="autoFillCaptchaBtn" class="btn-send-otp"
                            data-answer="{{ (int) session('admin_str1') + (int) session('admin_str2') }}">
                            <i class="fas fa-magic"></i> Auto Fill
                        </button>
                        <a href="{{ url('/admin') }}" class="btn-send-otp" style="padding: 0 13px;" title="Refresh Captcha">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    </div>
                    @error('login-captcha')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn-signin-primary">
                    <i class="fas fa-sign-in-alt mr-2"></i> Sign In
                </button>
            </form>
        </div>
    </div>

    <script src="{{ asset('adm_assets/assets/src/js/vendor/jquery-3.3.1.min.js') }}"></script>
    <script>
        document.getElementById('toggleAdminPass').addEventListener('click', function() {
            var input = document.getElementById('password');
            var icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        document.getElementById('autoFillCaptchaBtn').addEventListener('click', function() {
            var captchaInput = document.getElementById('login-captcha');
            captchaInput.value = this.getAttribute('data-answer');
            captchaInput.focus();
        });
    </script>
</body>

</html>

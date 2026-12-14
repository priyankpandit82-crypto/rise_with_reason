<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Login | {{ config('detailsApp.name') }}</title>
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- FAVICONS ICON -->
   <link rel="icon" type="image/png" href="{{asset('logo/favicon/favicon-96x96.png')}}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{asset('logo/favicon/favicon.svg')}}" />
    <link rel="shortcut icon" href="{{asset('logo/favicon/favicon.ico')}}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('logo/favicon/apple-touch-icon.png')}}" />
    <link rel="manifest" href="{{asset('logo/favicon/site.webmanifest')}}" />

    <link href="https://fonts.googleapis.com/css?family=Nunito+Sans:300,400,600,700,800" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('adm_assets/assets/plugins/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adm_assets/assets/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adm_assets/assets/plugins/ionicons/dist/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adm_assets/assets/plugins/icon-kit/dist/css/iconkit.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adm_assets/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('adm_assets/assets/dist/css/theme.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adm_assets/assets/css/style.css') }}">
    <script src="{{ asset('adm_assets/assets/src/js/vendor/modernizr-2.8.3.min.js') }}"></script>
    <style>
        html,
        body {
            min-height: 100%;
            margin: 0;
            background: rgb(27, 27, 23);
            overflow-x: hidden;
        }

        .auth-wrapper {
            min-height: 100vh;
            height: auto !important;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background: rgb(27, 27, 23);
        }

        .auth-wrapper .container-fluid,
        .auth-wrapper .row {
            width: 100%;
            height: auto !important;
            margin-left: 0;
            margin-right: 0;
        }

        .auth-wrapper .authentication-form {
            width: 100% !important;
            max-width: 390px;
            margin: 0 auto !important;
            padding: 24px 26px !important;
            border-radius: 10px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
        }

        .auth-wrapper .authentication-form .logo-centered {
            margin-top: 0 !important;
            margin-bottom: 16px !important;
            width: 100% !important;
            display: flex;
            justify-content: center;
        }

        .auth-wrapper .authentication-form .logo-centered a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #0b0e14;
            padding: 10px 18px;
            border-radius: 14px;
            border: 1px solid rgba(212, 175, 55, 0.35);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.16);
        }

        .auth-wrapper .authentication-form .logo-centered img {
            max-height: 76px;
            width: auto;
            max-width: 100%;
            height: auto;
            display: block;
        }

        .auth-wrapper .authentication-form .sign-btn {
            margin-top: 18px !important;
        }

        @media (max-width: 575.98px) {
            .auth-wrapper {
                padding: 16px 12px;
            }

            .auth-wrapper .authentication-form {
                padding: 20px 16px !important;
            }
        }
    </style>
</head>

<body>


    <div class="auth-wrapper">
        <div class="container-fluid px-0">
            <div class="row flex-row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-4 mx-auto px-0">

                    <div class="authentication-form mx-auto">
                        <div class="logo-centered">
                            <a href="{{ url('/admin') }}">
                                <img src="{{ asset('logo/logo.png') }}"
                                    alt="{{ config('detailsApp.name') }}">
                            </a>
                        </div>
                        <p>Welcome back! </p>
                        @if (session()->has('OtpMsg'))
                            <span class="text-danger text-center">{{ session('OtpMsg') }}</span>
                        @endif
                        @if (session()->has('loginmsg'))
                            <div class="alert alert-danger mb-3">{{ session('loginmsg') }}</div>
                        @endif
                        <form method="POST" action="{{ route('adminLogin') }}">
                            @csrf

                            <div class="form-group">
                                <a href="{{ url('/send-admin-otp') }}" class="btn btn-custom text-white pt-2">Send
                                    OTP</a>
                                    <br>
                                @if (session()->has('admin_otp'))
                                    <span class="text-danger text-center">{{ session('admin_otp') }}</span>
                                @endif
                            </div>

                            <div class="form-group">
                                <input type="text" class="form-control " name="otp" placeholder="Enter OTP" onkeypress='return event.charCode >= 48 && event.charCode <= 57' required>
                                <i class="ik ik-mail"></i>
                                @error('otp')
                                    <span style="margin-top: .25rem;font-size: 80%;color: #dc3545;">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <input id="email" type="email" placeholder="Enter Email"
                                    class="form-control @error('email') is-invalid @enderror" name="email" required
                                    autocomplete="email" autofocus>
                                <i class="ik ik-user"></i>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <input id="password" type="password" placeholder="Password"
                                    class="form-control @error('password') is-invalid @enderror" name="password"
                                    value="1234" required>
                                <i class="ik ik-lock"></i>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"
                                            style="height: 40px; border-radius: 25px 0 0 25px; background: #f4f5f7; color: #141414; font-weight: 700; padding: 0 12px;">
                                            {{ session('admin_str1') }} + {{ session('admin_str2') }} =
                                        </span>
                                    </div>
                                    <input type="text"
                                        class="form-control @error('login-captcha') is-invalid @enderror"
                                        style="border-radius: 0; padding: 0 10px; height: 40px; min-width: 0;"
                                        name="login-captcha" id="login-captcha"
                                        placeholder="Enter Answer"
                                        onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                        required>
                                    <div class="input-group-append">
                                        <a href="{{ url('/admin') }}"
                                            class="btn btn-custom text-white d-flex align-items-center justify-content-center"
                                            style="width: auto; height: 40px; border-radius: 0 25px 25px 0; padding: 0 14px;"
                                            title="Refresh Captcha">
                                            <span class="fas fa-sync-alt"></span>
                                        </a>
                                    </div>
                                </div>
                                @error('login-captcha')
                                    <span style="margin-top: .25rem;font-size: 80%;color: #dc3545;">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <div class="row">
                                <div class="col text-left">
                                    <a class="btn text-danger" href="{{ url('/forget-password') }}">
                                        {{ __('Forgot Password ??') }}
                                    </a>
                                </div>
                            </div>
                            <div class="sign-btn text-center">
                                <button class="btn btn-custom">Sign In</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('adm_assets/assets/src/js/vendor/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('adm_assets/assets/plugins/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('adm_assets/assets/plugins/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('adm_assets/assets/plugins/perfect-scrollbar/dist/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('adm_assets/assets/plugins/screenfull/dist/screenfull.js') }}"></script>

</body>

</html>

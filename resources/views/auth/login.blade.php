<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>satronga.com - Login</title>
    <script type="text/javascript">
        if (window.top !== window) {
            top.location = window.location.origin + '/admin/';
        }
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ asset('admin/uploads/logos/satronga-icon.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('admin') }}/styles/theme.css" rel="stylesheet" />
    <style>
        * {
            box-sizing: border-box;
        }

        body.login-page {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: radial-gradient(circle at top left, #1e1b4b 0%, #0f172a 48%, #020617 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            color: #0f172a;
        }

        .satronga-auth-card {
            width: 100%;
            max-width: 430px;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(2, 6, 23, 0.55), 0 0 0 1px rgba(148, 163, 184, 0.14);
        }

        .satronga-auth-header {
            background: linear-gradient(135deg, #0b1222 0%, #111c33 65%, #1e1b4b 100%);
            padding: 28px 24px 24px;
            text-align: center;
            border-bottom: 1px solid rgba(148, 163, 184, 0.14);
        }

        .satronga-auth-logo {
            max-height: 88px;
            width: auto;
            display: inline-block;
            margin-bottom: 10px;
            filter: drop-shadow(0 6px 16px rgba(0, 0, 0, 0.45));
        }

        .satronga-auth-domain {
            margin: 0;
            color: #f8fafc;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.2px;
        }

        .satronga-auth-subtitle {
            margin: 4px 0 0;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .satronga-auth-body {
            padding: 28px 28px 24px;
        }

        .satronga-auth-heading {
            margin: 0 0 18px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }

        .satronga-field {
            margin-bottom: 16px;
        }

        .satronga-field label {
            display: block;
            margin-bottom: 6px;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
        }

        .satronga-input-wrap {
            position: relative;
        }

        .satronga-input-wrap i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }

        .satronga-input {
            width: 100%;
            height: 42px;
            padding: 8px 14px 8px 38px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13.5px;
            color: #0f172a;
            background: #f8fafc;
            transition: all 0.15s ease;
        }

        .satronga-input:focus {
            outline: none;
            background: #ffffff;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }

        .satronga-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 6px 0 20px;
            font-size: 12.5px;
        }

        .satronga-remember {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #475569;
            font-weight: 500;
            margin: 0;
            cursor: pointer;
        }

        .satronga-link {
            color: #4f46e5;
            font-weight: 600;
            text-decoration: none;
        }

        .satronga-link:hover {
            color: #4338ca;
            text-decoration: underline;
        }

        .satronga-btn-submit {
            width: 100%;
            height: 44px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(79, 70, 229, 0.35);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .satronga-btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(79, 70, 229, 0.45);
        }

        .satronga-alert {
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 12.5px;
            margin-bottom: 16px;
        }

        .satronga-alert-danger {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .satronga-alert-success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .satronga-auth-footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 14px 24px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
        }
    </style>
</head>

<body class="login-page">
    <div class="satronga-auth-card">
        <div class="satronga-auth-header">
            <img src="{{ asset('admin/uploads/logos/satronga-logo.png') }}" alt="satronga.com Logo" class="satronga-auth-logo">
            <h1 class="satronga-auth-domain">satronga.com</h1>
            <p class="satronga-auth-subtitle">Wholesale ERP &amp; Order Routing</p>
        </div>

        <div class="satronga-auth-body">
            @if (session('status'))
                <div class="satronga-alert satronga-alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="satronga-alert satronga-alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div id="login">
                <h2 class="satronga-auth-heading">Sign in to your account</h2>
                <form action="{{ route('login') }}" method="POST" accept-charset="utf-8">
                    @csrf
                    <div class="satronga-field">
                        <label for="email">Email Address</label>
                        <div class="satronga-input-wrap">
                            <i class="fa fa-envelope"></i>
                            <input id="email" class="satronga-input" type="email" name="email"
                                value="{{ old('email') }}" required autofocus placeholder="you@satronga.com">
                        </div>
                    </div>

                    <div class="satronga-field">
                        <label for="password">Password</label>
                        <div class="satronga-input-wrap">
                            <i class="fa fa-lock"></i>
                            <input id="password" class="satronga-input" type="password" name="password"
                                required autocomplete="current-password" placeholder="Enter your password">
                        </div>
                    </div>

                    <div class="satronga-row">
                        <label class="satronga-remember" for="remember">
                            <input type="checkbox" name="remember" value="1" id="remember">
                            <span>Remember me</span>
                        </label>
                        <a href="#forgot_password" class="satronga-link forgot_password_link">Forgot password?</a>
                    </div>

                    <button type="submit" class="satronga-btn-submit">
                        Sign In &nbsp;<i class="fa fa-arrow-right"></i>
                    </button>
                </form>
            </div>

            <div id="forgot_password" style="display: none;">
                <h2 class="satronga-auth-heading">Reset your password</h2>
                <form action="{{ Route::has('password.email') ? route('password.email') : '#' }}" method="POST">
                    @csrf
                    <div class="satronga-field">
                        <label for="forgot_email">Email Address</label>
                        <div class="satronga-input-wrap">
                            <i class="fa fa-envelope"></i>
                            <input id="forgot_email" type="email" name="email" class="satronga-input"
                                placeholder="Enter your account email" required>
                        </div>
                    </div>
                    <button type="submit" class="satronga-btn-submit">Send Reset Link</button>
                    <div style="text-align:center;margin-top:14px;">
                        <a href="#login" class="satronga-link login_link"><i class="fa fa-chevron-left"></i> Back to Sign In</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="satronga-auth-footer">
            &copy; {{ date('Y') }} <strong>satronga.com</strong> &middot; All rights reserved
        </div>
    </div>

    <script src="{{ asset('admin') }}/js/jquery-2.0.3.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            localStorage.clear();
            $('.forgot_password_link').on('click', function (e) {
                e.preventDefault();
                $('#login').hide();
                $('#forgot_password').fadeIn(150);
            });
            $('.login_link').on('click', function (e) {
                e.preventDefault();
                $('#forgot_password').hide();
                $('#login').fadeIn(150);
            });
            if (window.location.hash === '#forgot_password') {
                $('#login').hide();
                $('#forgot_password').show();
            }
        });
    </script>
</body>

</html>

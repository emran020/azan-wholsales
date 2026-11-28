{{-- <x-guest-layout>
<x-auth-card>
<x-slot name="logo">
<a href="/">
      <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
</a>
</x-slot>

<!-- Session Status -->
<x-auth-session-status class="mb-4" :status="session('status')" />

<!-- Validation Errors -->
<x-auth-validation-errors class="mb-4" :errors="$errors" />

<form method="POST" action="{{ route('login') }}">
@csrf

<!-- Email Address -->
<div>
      <x-label for="email" :value="__('Email')" />

      <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
         autofocus />
</div>

<!-- Password -->
<div class="mt-4">
      <x-label for="password" :value="__('Password')" />

      <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
</div>

<!-- Remember Me -->
<div class="block mt-4">
      <label for="remember_me" class="inline-flex items-center">
         <input id="remember_me" type="checkbox"
            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
            name="remember">
         <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
      </label>
</div>

<div class="flex items-center justify-end mt-4">
      @if (Route::has('password.request'))
         <a class="underline text-sm text-gray-600 hover:text-gray-900"
            href="{{ route('password.request') }}">
            {{ __('Forgot your password?') }}
         </a>
      @endif

      <x-button class="ml-3">
         {{ __('Log in') }}
      </x-button>
</div>
</form>
</x-auth-card>
</x-guest-layout> --}}



<html>

<head>
    <meta charset="utf-8">
    <title>Login</title>
    <script type="text/javascript">
        if (window.top !== window) {
            top.location = window.location.origin + '/admin/';
        }
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ asset('admin') }}/uploads/logos/Euroasia.jpg" />
    <link href="{{ asset('admin') }}/styles/theme.css" rel="stylesheet" />
    <link href="{{ asset('admin') }}/styles/style.css" rel="stylesheet" />
    <link href="{{ asset('admin') }}/styles/helpers/login.css" rel="stylesheet" />
    <script type="text/javascript" src="{{ asset('admin') }}/js/jquery-2.0.3.min.js"></script>
    <!--[if lt IE 9]>
<script src="{{ asset('admin') }}/js/respond.min.js"></script>
<![endif]-->
    <style>
        body {
            min-width: 350px;
        }

        .bblue {
            background: #fff !important;
        }

        .login-page .page-back {
            display: flex;
            align-items: center;
            flex-direction: column;
            justify-content: center;
            background-size: cover !important;
            background-position: center !important;
            background-image: src="{{ asset('admin') }}/images/login-bgs/4.jpg') }}" !important;
        }

        .contents {
            margin: 16px;
            border-radius: 6px;
            padding: 32px 16px;
            background: rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.2);
        }

        .login-content,
        .login-page .login-form-links {
            margin-top: 20px;
            border-radius: 6px;
        }

    </style>
</head>

<body class="login-page">
    <noscript>
        <div class="global-site-notice noscript">
            <div class="notice-inner">
                <p>
                    <strong>JavaScript seems to be disabled in your browser.</strong><br>You must have JavaScript
                    enabled in
                    your browser to utilize the functionality of this website.
                </p>
            </div>
        </div>
    </noscript>
    <div class="page-back">
        <div class="contents">
            <div class="text-center">
                <img src="{{ asset('admin') }}/uploads/logos/saverspharma-logo.png" alt="Azan Wholesale"
                    style="margin-bottom:10px;width:250px" />
            </div>
            <div id="login">
                <div class="container">
                    <div class="login-form-div">
                        <div class="login-content">
                            <form action="{{ route('login') }}" class="login" data-toggle="validator"
                                method="post" accept-charset="utf-8">
                                <input type="hidden" name="token" value="4bfbefce955bd249c175fb21f46f0a9c" />
                                @csrf
                                <div class="div-title col-sm-12">
                                    <h3 class="text-primary">Please login to your account.</h3>
                                </div>
                                <div class="col-sm-12">
                                    <div class="textbox-wrap form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon" for="email" :value="__('Email')"><i
                                                    class="fa fa-user"></i></span>
                                            <input id="email" class="block mt-1 w-full form-control" type="email" name="email"
                                                :value="old('email')" value="" required  placeholder="User Name" />
                                        </div>
                                    </div>
                                    <div class="textbox-wrap form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon" for="password" :value="__('Password')"><i
                                                    class="fa fa-key"></i></span>
                                            <input id="" class="block mt-1 w-full form-control" type="password"
                                                name="password" value="" required  placeholder="Password" />
                                        </div>
                                    </div>
                                </div>
                                <div class="form-action col-sm-12">
                                    <div class="checkbox pull-left">
                                        <div class="custom-checkbox">
                                            <input type="checkbox" name="remember" value="1" id="remember" />
                                        </div>
                                        <span class="checkbox-text pull-left"><label for="remember">Remember
                                                me</label></span>
                                    </div>
                                    <button type="submit" class="btn btn-success pull-right">Login &nbsp; <i
                                            class="fa fa-sign-in"></i></button>
                                </div>

                            </form>
                            <div class="clearfix"></div>
                        </div>
                        <div class="login-form-links link2">
                            <h4 class="text-danger">Forgot your password?</h4>
                            <span>Don't worry!</span>
                            <a href="#forgot_password" class="text-danger forgot_password_link">click here</a>
                            <span>to reset</span>
                        </div>
                    </div>
                </div>
            </div>
            <div id="forgot_password" style="display: none;">
                <div class=" container">
                    <div class="login-form-div">
                        <div class="login-content">
                            <div class="div-title col-sm-12">
                                <h3 class="text-primary">Forgot Password</h3>
                            </div>
                            <form action=""
                                class="login" data-toggle="validator" method="post" accept-charset="utf-8">
                                <input type="hidden" name="token" value="4bfbefce955bd249c175fb21f46f0a9c" />
                                <div class="col-sm-12">
                                    <p>
                                        Please type email address to get reset instructions
                                    </p>
                                    <div class="textbox-wrap form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon "><i class="fa fa-envelope"></i></span>
                                            <input type="email" name="forgot_email" class="form-control "
                                                placeholder="Email Address" required="required" />
                                        </div>
                                    </div>
                                    <div class="form-action">
                                        <a class="btn btn-success pull-left login_link" href="#login">
                                            <i class="fa fa-chevron-left"></i> Back </a>
                                        <button type="submit" class="btn btn-primary pull-right">
                                            Submit &nbsp;&nbsp; <i class="fa fa-envelope"></i>
                                        </button>
                                    </div>

                                </div>
                            </form>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('admin') }}/js/jquery.js"></script>
    <script src="{{ asset('admin') }}/js/bootstrap.min.js"></script>
    <script src="{{ asset('admin') }}/js/jquery.cookie.js"></script>
    <script src="{{ asset('admin') }}/js/login.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            localStorage.clear();
            var hash = window.location.hash;
            if (hash && hash != '') {
                $("#login").hide();
                $(hash).show();
            }
        });
    </script>
</body>

</html>

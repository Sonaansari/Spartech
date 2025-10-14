<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Spar Tech - Admin Login</title>

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('admin/assets/img/spartech.png') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/style.css') }}">
</head>
<body class="account-page">
    <div class="main-wrapper">
        <div class="account-content">
            <div class="login-wrapper">
                 <div class="login-img">
                    <img src="{{ asset('admin/assets/img/login.jpg') }}" alt="login image">
                </div>
                <div class="login-content">
                    <div class="login-userset">
                        <div class="login-logo">
                            <img src="{{ asset('admin/assets/img/spartech.png') }}" alt="logo" style="height: auto; max-width: 340% !important;">
                        </div>
                        <div class="login-userheading">
                            <h3>Sign In</h3>
                            <h4>Please login to your account</h4>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('admin.login.submit') }}" method="POST" class="form-login">
                            @csrf

                            <label>Email</label>
                            <div class="form-addons mb-3">
                                <input type="text" name="email" value="{{ old('email') }}" placeholder="Enter your email address" class="form-control">
                                <img src="{{ asset('admin/assets/img/icons/mail.svg') }}" alt="mail icon">
                            </div>

                            <label>Password</label>
                            <div class="pass-group mb-3">
                                <input type="password" name="password" class="pass-input form-control" placeholder="Enter your password">
                                <span class="fas toggle-password fa-eye-slash"></span>
                            </div>

                    
                            <div class="mb-3">
                                <a href="{{ url('/password/reset') }}" class="hover-a">Forgot Password?</a>
                            </div>

                            <div class="form-login mb-3">
                                <button type="submit" class="btn btn-login">Sign In</button>
                            </div>
                        </form>
                        
                    </div>
                </div>

               
            </div>
        </div>
    </div>

    <script src="{{ asset('admin/assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/feather.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/script.js') }}"></script>
</body>
</html>

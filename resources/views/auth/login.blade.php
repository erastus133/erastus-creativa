<!DOCTYPE HTML>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login Admin &mdash; Creativa Studio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Masuk ke dashboard admin Creativa Studio">

    <link href="https://fonts.googleapis.com/css?family=Cormorant+Garamond:300,300i,400,400i,500,600i,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Satisfy" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/flexslider.css') }}">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/style.css') }}">
    <script src="{{ asset('assets-admin/js/modernizr-2.6.2.min.js') }}"></script>
    <style>
        .login-section {
            padding-top: 180px;
            padding-bottom: 60px;
        }

        .login-form {
            max-width: 520px;
            margin: 0 auto;
            padding: 32px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.04);
        }

        .login-form .section-heading {
            margin-bottom: 16px;
        }

        .login-form .form-control {
            height: 46px;
            color: #fff;
            background: rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 4px;
            font-family: Arial, sans-serif;
            font-size: 16px;
            box-shadow: none;
        }

        .login-form .form-control:focus {
            border-color: #fb6e14;
            box-shadow: none;
        }

        .login-form label {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 400;
        }

        .login-form .form-group {
            margin-bottom: 14px;
        }

        .login-form .btn-primary {
            width: 100%;
            margin-top: 4px;
        }

        .login-form .back-link {
            display: inline-block;
            margin-top: 12px;
            color: rgba(255, 255, 255, 0.65);
        }

        .login-form .back-link:hover,
        .login-form .back-link:focus {
            color: #fb6e14;
        }

        .login-form .alert {
            margin-bottom: 22px;
        }

        @media (max-width: 767px) {
            .login-section {
                padding-top: 150px;
                padding-bottom: 50px;
            }

            .login-form {
                padding: 24px 20px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets-admin/css/admin-monochrome.css') }}">
</head>

<body class="admin-theme">
    <div class="fh5co-loader"></div>

    <div id="page">
        <nav class="fh5co-nav" role="navigation">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12 text-center logo-wrap">
                        <div id="fh5co-logo">
                            <a href="{{ route('guest.home') }}">Creativa Studio<span>.</span></a>
                        </div>
                    </div>
                    <div class="col-xs-12 text-center menu-1 menu-wrap">
                        <ul>
                            <li><a href="{{ route('guest.home') }}">Home</a></li>
                            <li><a href="{{ route('menu') }}">Services</a></li>
                            <li class="has-dropdown">
                                <a href="#">Portofolio</a>
                                <ul class="dropdown">
                                    <li><a href="#">Branding</a></li>
                                    <li><a href="#">Illustration</a></li>
                                    <li><a href="#">UI/UX Design</a></li>
                                </ul>
                            </li>
                            <li><a href="#">Booking Now</a></li>
                            <li><a href="{{ route('guest.about') }}">About</a></li>
                            <li><a href="#">Contact</a></li>
                            <li class="active"><a href="{{ route('login') }}">LOGIN</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <main class="fh5co-section login-section">
            <div class="container">
                <div class="login-form">
                    <div class="section-heading text-center">
                        <h2>Admin Login</h2>
                        <p>Silakan masuk untuk mengelola dashboard admin</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login.process') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ old('email') }}" placeholder="admin@creativa.com"
                                autocomplete="username" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control"
                                placeholder="Masukkan password" autocomplete="current-password" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Masuk Sebagai Admin</button>
                    </form>

                    <div class="text-center">
                        <a href="{{ route('guest.home') }}" class="back-link">&larr; Kembali ke Beranda Utama</a>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="{{ asset('assets-admin/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets-admin/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets-admin/js/jquery.easing.1.3.js') }}"></script>
    <script src="{{ asset('assets-admin/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('assets-admin/js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('assets-admin/js/jquery.flexslider-min.js') }}"></script>
    <script src="{{ asset('assets-admin/js/main.js') }}"></script>
</body>

</html>

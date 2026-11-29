@extends('layouts.guest.app')

@section('title', 'Login')

@section('content')
    <main class="fh5co-section login-section">
        <div class="container">
            <div class="login-form">
                <div class="section-heading text-center">
                    <h2>Login</h2>
                    <p>Silakan masuk untuk mengakses akun kamu</p>
                </div>

                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Alert kalau email / password salah --}}
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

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
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                            value="{{ old('email') }}" placeholder="Masukkan email"
                            autocomplete="username" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Masukkan password" autocomplete="current-password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Login</button>
                </form>

                <div class="text-center">
                    <a href="{{ route('password.request') }}" class="back-link">Lupa password?</a><br>
                    <a href="{{ route('register') }}" class="back-link">Belum punya akun? Register</a><br>
                    <a href="{{ route('guest.home') }}" class="back-link">&larr; Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </main>
@endsection

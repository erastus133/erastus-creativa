@extends('layouts.guest.app')

@section('title', 'Login')

@section('content')
    <main class="fh5co-section login-section">
        <div class="container">
            <div class="login-form">
                <div class="section-heading text-center">
                    <h2>Login</h2>
                    <p>Silakan masuk untuk membuka dashboard admin</p>
                </div>

                {{-- Alert kalau username / password salah --}}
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
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control"
                            value="{{ old('username') }}" placeholder="Masukkan username"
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
                    <a href="{{ route('register') }}" class="back-link">Belum punya akun? Register</a><br>
                    <a href="{{ route('guest.home') }}" class="back-link">&larr; Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </main>
@endsection

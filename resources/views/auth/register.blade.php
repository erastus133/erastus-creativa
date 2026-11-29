@extends('layouts.guest.app')

@section('title', 'Register')

@section('content')
    <main class="fh5co-section login-section">
        <div class="container">
            <div class="login-form">
                <div class="section-heading text-center">
                    <h2>Register</h2>
                    <p>Buat akun baru Creativa Studio. Akun baru otomatis mendapat role <strong>Pelanggan</strong>.</p>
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

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" class="form-control"
                            value="{{ old('name') }}" placeholder="Nama lengkap" autocomplete="name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                            value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control" placeholder="Ulangi password" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Register</button>
                </form>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="back-link">Sudah punya akun? Login</a><br>
                    <a href="{{ route('guest.home') }}" class="back-link">&larr; Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </main>
@endsection

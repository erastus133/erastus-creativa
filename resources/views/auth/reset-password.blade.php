@extends('layouts.guest.app')

@section('title', 'Reset Password')

@section('content')
    <main class="fh5co-section login-section">
        <div class="container">
            <div class="login-form">
                <div class="section-heading text-center">
                    <h2>Reset Password</h2>
                    <p>Buat password baru untuk akun kamu.</p>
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

                <form action="{{ route('password.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                            value="{{ old('email', $email) }}" placeholder="nama@email.com" autocomplete="email" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control" placeholder="Ulangi password baru" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Reset Password</button>
                </form>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="back-link">&larr; Kembali ke Login</a>
                </div>
            </div>
        </div>
    </main>
@endsection

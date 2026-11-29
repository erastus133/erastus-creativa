@extends('layouts.guest.app')

@section('title', 'Lupa Password')

@section('content')
    <main class="fh5co-section login-section">
        <div class="container">
            <div class="login-form">
                <div class="section-heading text-center">
                    <h2>Lupa Password</h2>
                    <p>Masukkan email akun kamu, kami akan mengirim link untuk membuat password baru.</p>
                </div>

                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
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

                <form action="{{ route('password.email') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                            value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Kirim Link Reset</button>
                </form>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="back-link">&larr; Kembali ke Login</a>
                </div>
            </div>
        </div>
    </main>
@endsection

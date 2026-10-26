<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function processLogin(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $username = $request->input('username');
        $password = $request->input('password');

        if ($username === $password) {
            $admin = User::firstOrCreate(
                ['email' => 'admin@creativa.com'],
                ['name' => 'Admin Creativa', 'password' => Str::random(40)]
            );

            Auth::login($admin);
            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return redirect()->route('login')
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

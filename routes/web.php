<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PortofolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('guest.home');

Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/about', [AboutController::class, 'guest'])->name('guest.about');

// Autentikasi
Route::get('/auth', [AuthController::class, 'showLogin'])->name('login');
Route::post('/auth', [AuthController::class, 'processLogin'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Lupa password
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.store');

// Butuh login (semua role)
Route::middleware('auth')->group(function () {
    Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
});

// Khusus Admin
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin/menu', [MenuController::class, 'adminIndex'])->name('admin.menu');
    Route::get('/admin/about', [AboutController::class, 'admin'])->name('admin.about');

    //layanan
    Route::get('/admin/layanan', [LayananController::class, 'index'])->name('admin.layanan.index');
    Route::get('/admin/layanan/create', [LayananController::class, 'create'])->name('admin.layanan.create');
    Route::post('/admin/layanan', [LayananController::class, 'store'])->name('admin.layanan.store');
    Route::get('/admin/layanan/{layanan}/edit', [LayananController::class, 'edit'])->name('admin.layanan.edit');
    Route::put('/admin/layanan/{layanan}', [LayananController::class, 'update'])->name('admin.layanan.update');
    Route::delete('/admin/layanan/{layanan}', [LayananController::class, 'destroy'])->name('admin.layanan.destroy');

    //booking
    Route::get('/admin/booking', [BookingController::class, 'index'])->name('admin.booking');
    Route::get('/admin/booking/create', [BookingController::class, 'create'])->name('admin.booking.create');
    Route::post('/admin/booking', [BookingController::class, 'store'])->name('admin.booking.store');
    Route::get('/admin/booking/{booking}/edit', [BookingController::class, 'edit'])->name('admin.booking.edit');
    Route::put('/admin/booking/{booking}', [BookingController::class, 'update'])->name('admin.booking.update');
    Route::delete('/admin/booking/{booking}', [BookingController::class, 'destroy'])->name('admin.booking.destroy');
    Route::put('/admin/booking/{id}/status', [BookingController::class, 'updateStatus'])->name('admin.booking.updateStatus');

    //portofolio
    Route::get('/admin/portofolio', [PortofolioController::class, 'index'])->name('admin.portofolio.index');
    Route::get('/admin/portofolio/create', [PortofolioController::class, 'create'])->name('admin.portofolio.create');
    Route::post('/admin/portofolio', [PortofolioController::class, 'store'])->name('admin.portofolio.store');
    Route::get('/admin/portofolio/{portofolio}/edit', [PortofolioController::class, 'edit'])->name('admin.portofolio.edit');
    Route::put('/admin/portofolio/{portofolio}', [PortofolioController::class, 'update'])->name('admin.portofolio.update');
    Route::delete('/admin/portofolio/{portofolio}', [PortofolioController::class, 'destroy'])->name('admin.portofolio.destroy');
});

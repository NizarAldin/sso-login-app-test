<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleController;
use App\Mail\SelamatDatangMail;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// ===== Halaman untuk tamu (belum login) =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

// ===== Halaman yang wajib login =====
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/notifikasi/baca-semua', [DashboardController::class, 'bacaSemua'])->name('notifikasi.baca');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ===== Tugas 5: pratinjau email di browser (hanya saat APP_ENV=local) =====
// Buka /preview/selamat-datang/html dan /preview/selamat-datang/markdown lalu bandingkan.
if (app()->isLocal()) {
    Route::get('/preview/selamat-datang/{format}', function (string $format) {
        abort_unless(in_array($format, ['html', 'markdown']), 404);

        $user = auth()->user() ?? new User(['name' => 'Nama Contoh', 'email' => 'contoh@mail.ugm.ac.id']);

        return new SelamatDatangMail($user, $format);
    });
}

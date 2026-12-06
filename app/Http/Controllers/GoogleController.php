<?php

namespace App\Http\Controllers;

use App\Jobs\KirimEmailSelamatDatang;
use App\Mail\LoginBaruMail;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // 1) Arahkan user ke halaman login Google
    public function redirect()
    {
        $provider = Socialite::driver('google');

        // Tugas 2: parameter 'hd' membuat Google hanya menampilkan akun domain kampus.
        // Ini hanya petunjuk di sisi Google. Penolakan sebenarnya ada di callback().
        if ($domain = config('services.google.allowed_domain')) {
           $provider = $provider->with(['hd' => 'mail.ugm.ac.id']);
        }

        return $provider->redirect();
    }

    // 2) Google mengembalikan user ke sini setelah login berhasil
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        // Tugas 2: tolak email di luar domain kampus
        $domain = config('services.google.allowed_domain');
        $email  = strtolower((string) $googleUser->getEmail());

        if ($domain && ! str_ends_with($email, '@'.strtolower($domain))) {
            return redirect()->route('login')
                ->with('error', 'Hanya email @'.$domain.' yang boleh login.');
        }

        // 3) Cari user berdasarkan google_id, atau email (jika dulu daftar manual)
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        $userBaru = false;

        if (! $user) {
            // 4a) Belum terdaftar -> buat akun baru
            $user = User::create([
                'name'              => $googleUser->getName(),
                'email'             => $googleUser->getEmail(),
                'google_id'         => $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar(),
                'email_verified_at' => now(),
            ]);
            $userBaru = true;
        } else {
            // 4b) Sudah terdaftar -> perbarui data Google-nya
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ]);
        }

        // 5) Login-kan user ke aplikasi Laravel
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        // 6) Khusus user baru: kirim email & notifikasi lewat queue
        if ($userBaru) {
            KirimEmailSelamatDatang::dispatch($user);

            // Dikirim ke semua admin (modul asli hanya ke admin pertama)
            $admins = User::where('role', 'admin')->get();
            Notification::send($admins, new UserBaruNotification($user));
        }

        // 7) Tugas 3: setiap login (user baru atau lama), kirim email "login baru" lewat queue
        Mail::to($user->email)->queue(new LoginBaruMail($user, now(), $request->ip()));

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang, '.$user->name.'!');
    }
}

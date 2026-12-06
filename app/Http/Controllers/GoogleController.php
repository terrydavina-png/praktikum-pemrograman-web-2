<?php

namespace App\Http\Controllers;

use App\Jobs\KirimEmailSelamatDatang;
use App\Mail\LoginBaruMail;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // 1) Arahkan user ke halaman login Google
    public function redirect()
    {
        $driver = Socialite::driver('google');

        // Petunjuk tampilan: dioptimalkan untuk domain tertentu (jika diatur di .env)
        $domain = config('services.google.allowed_domain');
        if ($domain) {
            $driver = $driver->with(['hd' => $domain]);
        }

        return $driver->redirect();
    }

    // 2) Google mengembalikan user ke sini setelah login berhasil
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            Log::warning('Login Google gagal: '.$e->getMessage());

            $tujuan = $user->level === 'admin' ? route('dashboard') : route('buku.list');

            return redirect()->intended($tujuan)
                ->with('success', 'Selamat datang, '.$user->name.'!');
        }

        // Pembatasan domain email (pemeriksaan sebenarnya ada di server)
        $domain = config('services.google.allowed_domain');
        if ($domain && ! str_ends_with(strtolower((string) $googleUser->getEmail()), '@'.strtolower($domain))) {
            return redirect()->route('login')
                ->with('error', 'Hanya email @'.$domain.' yang diperbolehkan login.');
        }

        // 3) Cari user berdasarkan google_id atau email (akun lama tetap dikenali)
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        $userBaru = false;

        if (! $user) {
            // 4a) Belum terdaftar -> buat akun baru (level bawaan: user)
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
            ]);
            $userBaru = true;
        } else {
            // 4b) Sudah terdaftar -> perbarui data Google-nya (level TIDAK diubah)
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ]);
        }

        // 5) Login-kan user
        Auth::login($user);
        $request->session()->regenerate();

        // Tugas 3: email "login baru" untuk setiap login (lewat queue)
        Mail::to($user->email)->send(new LoginBaruMail(
            $user,
            $request->ip(),
            now()->format('d-m-Y H:i:s'),
        ));

        // 6) Khusus user baru: email selamat datang & notifikasi ke SEMUA admin
        if ($userBaru) {
            KirimEmailSelamatDatang::dispatch($user);

            $admins = User::where('level', 'admin')->get();
            Notification::send($admins, new UserBaruNotification($user));
        }

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang, '.$user->name.'!');
    }
}

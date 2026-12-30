<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AppSettings;
use App\Support\SecurityMonitor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/**
 * Sign in with Google. Client ID/Secret dipasang Admin di
 * Pengaturan Integrasi (secret terenkripsi di DB), bukan .env.
 */
class GoogleAuthController extends Controller
{
    private function buildDriver(): ?\Laravel\Socialite\Contracts\Provider
    {
        $clientId = AppSettings::get('google_client_id');
        $clientSecret = AppSettings::get('google_client_secret');
        $redirectUri = AppSettings::get('google_redirect_uri') ?: url('/auth/google/callback');

        if (blank($clientId) || blank($clientSecret)) {
            return null;
        }

        config([
            'services.google.client_id' => $clientId,
            'services.google.client_secret' => $clientSecret,
            'services.google.redirect' => $redirectUri,
        ]);

        return Socialite::driver('google')->redirectUrl($redirectUri);
    }

    public function redirect(): RedirectResponse
    {
        $driver = $this->buildDriver();
        if (! $driver) {
            return redirect()->route('login')->with(
                'error',
                'Login Google belum aktif. Admin memasangnya di Pengaturan Integrasi.'
            );
        }

        return $driver->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        $driver = $this->buildDriver();
        if (! $driver) {
            return redirect()->route('login')->with('error', 'Login Google belum aktif.');
        }

        try {
            $googleUser = $driver->user();
        } catch (Throwable) {
            $locked = SecurityMonitor::loginFailed($request, 'google:'.SecurityMonitor::ipHash($request->ip()), 'google');
            return redirect()->route('login')->with('error', $locked ? 'Login Google gagal berulang. Coba lagi dalam '.$locked->remainingMinutes().' menit.' : 'Autentikasi Google dibatalkan atau gagal.');
        }

        $googleId = (string) $googleUser->getId();
        $email = strtolower(trim((string) $googleUser->getEmail()));
        $raw = method_exists($googleUser, 'getRaw') ? (array) $googleUser->getRaw() : [];
        $emailVerified = filter_var(
            $raw['email_verified'] ?? $raw['verified_email'] ?? false,
            FILTER_VALIDATE_BOOLEAN
        );

        if ($googleId === '' || $email === '') {
            SecurityMonitor::loginFailed($request, 'google:'.$googleId, 'google');
            return redirect()->route('login')->with('error', 'Akun Google tidak memberikan email.');
        }

        $user = User::where('google_id', $googleId)->first();

        if (! $user) {
            // Menautkan/membuat akun dari email hanya bila email Google terverifikasi.
            if (! $emailVerified) {
                SecurityMonitor::loginFailed($request, $email, 'google');
                return redirect()->route('login')->with(
                    'error',
                    'Email Google belum terverifikasi, jadi tidak bisa ditautkan. Masuk dengan email + password dulu.'
                );
            }
            $user = User::where('email', $email)->first();
            if ($user && $user->google_id && $user->google_id !== $googleId) {
                SecurityMonitor::loginFailed($request, $email, 'google');
                return redirect()->route('login')->with('error', 'Email ini sudah tertaut ke akun Google lain.');
            }
            if (! $user) {
                $user = User::create([
                    'name' => $googleUser->getName() ?: $email,
                    'email' => $email,
                    'role' => 'client',
                    'google_id' => $googleId,
                    'avatar' => $googleUser->getAvatar(),
                    'email_verified_at' => now(),
                    'password' => Hash::make(Str::random(40)),
                ]);
            }
        }

        if ($user->google_id !== $googleId) {
            $user->update([
                'google_id' => $googleId,
                'avatar' => $googleUser->getAvatar() ?: $user->avatar,
                'email_verified_at' => $user->email_verified_at ?: now(),
            ]);
        }

        if ($locked = SecurityMonitor::lockedFor($request, $email)) {
            return redirect()->route('login')->with('error', 'Terlalu banyak login gagal. Coba lagi dalam '.$locked->remainingMinutes().' menit.');
        }
        SecurityMonitor::loginSucceeded($request, $email);
        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Berhasil masuk dengan akun Google!');
    }
}

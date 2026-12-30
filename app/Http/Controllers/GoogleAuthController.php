<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    private function buildDriver(): ?\Laravel\Socialite\Contracts\Provider
    {
        $clientId = Setting::getValue('google_client_id') ?: config('services.google.client_id');
        $clientSecret = Setting::getValue('google_client_secret') ?: config('services.google.client_secret');
        $redirectUri = url('/auth/google/callback');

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
                'Login Google belum dikonfigurasi oleh Admin. Silakan masuk dengan email atau atur Client ID & Secret di menu Admin → Google OAuth.'
            );
        }

        return $driver->redirect();
    }

    public function callback(): RedirectResponse
    {
        $driver = $this->buildDriver();
        if (! $driver) {
            return redirect()->route('login')->with(
                'error',
                'Login Google belum dikonfigurasi oleh Admin.'
            );
        }

        try {
            $googleUser = $driver->user();
        } catch (Throwable $e) {
            $detail = config('app.debug') ? ' (' . $e->getMessage() . ')' : '';

            return redirect()->route('login')->with(
                'error',
                'Autentikasi Google dibatalkan atau gagal' . $detail
            );
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if (! $user) {
            $user = User::create([
                'name' => $googleUser->getName() ?: $googleUser->getEmail(),
                'email' => $googleUser->getEmail(),
                'role' => 'client',
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
                'password' => Hash::make(Str::random(32)),
            ]);
        } else {
            $user->update([
                'google_id' => $user->google_id ?: $googleUser->getId(),
                'avatar' => $googleUser->getAvatar() ?: $user->avatar,
            ]);
        }

        Auth::login($user, true);

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Berhasil masuk dengan akun Google!');
    }
}

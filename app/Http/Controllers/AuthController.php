<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use App\Support\AppSettings;
use App\Support\SecurityMonitor;
use App\Support\Turnstile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if ($locked = SecurityMonitor::lockedFor($request, $credentials['email'])) {
            return back()->withErrors(['email' => 'Terlalu banyak login gagal. Coba lagi dalam '.$locked->remainingMinutes().' menit.'])->onlyInput('email');
        }
        if (! Turnstile::verify($request)) {
            return back()->withErrors(['email' => 'Verifikasi Cloudflare gagal. Coba lagi.'])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            SecurityMonitor::loginSucceeded($request, $credentials['email']);
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        $locked = SecurityMonitor::loginFailed($request, $credentials['email'], 'password');
        return back()
            ->withErrors(['email' => $locked ? 'Login gagal lebih dari '.SecurityMonitor::maxFailures().'x. Akun dibanned sementara '.$locked->remainingMinutes().' menit.' : 'Email atau password salah.'])
            ->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        if (! Turnstile::verify($request)) {
            return back()->withErrors(['email' => 'Verifikasi Cloudflare gagal. Coba lagi.'])->withInput();
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => 'client',
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil! Selamat berlatih CPNS.');
    }

    public function showForgot(): View
    {
        return view('auth.forgot');
    }

    public function forgot(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);
        if (! Turnstile::verify($request)) {
            return back()->withErrors(['email' => 'Verifikasi Cloudflare gagal. Coba lagi.'])->onlyInput('email');
        }
        if (! AppSettings::applySmtpConfig()) {
            return back()
                ->withErrors(['email' => 'Email reset belum aktif. Hubungi Admin CATCPNS.'])
                ->onlyInput('email');
        }

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withErrors(['email' => 'Email reset gagal dikirim. Coba lagi atau hubungi Admin.'])
                ->onlyInput('email');
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withErrors(['email' => 'Terlalu sering meminta link reset. Tunggu sebentar lalu coba lagi.'])
                ->onlyInput('email');
        }

        return back()->with('success', 'Bila email terdaftar, link reset password sudah dikirim.');
    }

    public function showReset(Request $request, string $token): View
    {
        return view('auth.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);
        if (! Turnstile::verify($request)) {
            return back()->withErrors(['email' => 'Verifikasi Cloudflare gagal. Coba lagi.']);
        }
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Password diganti. Silakan masuk.')
            : back()->withErrors(['email' => 'Link reset tidak valid atau kedaluwarsa.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Anda telah keluar dari akun.');
    }

    public function showProfile(): View
    {
        return view('profile.edit', [
            'user' => Auth::user(),
            'passkeys' => Auth::user()->passkeys()->latest()->get(),
            'passkeyEnabled' => AppSettings::passkeyEnabled(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        if (! Turnstile::verify($request)) {
            return back()->withErrors(['email' => 'Verifikasi Cloudflare gagal. Coba lagi.'])->withInput();
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $payload = ['name' => $validated['name']];
        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $request->user()->update($payload);

        return back()->with('success', 'Pengaturan profil berhasil diperbarui.');
    }

    public function updateLogo(Request $request): RedirectResponse
    {
        $request->validate([
            'logo' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ], [
            'logo.required' => 'Pilih file gambar logo terlebih dahulu.',
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus PNG, JPG, JPEG, atau WebP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        $old = Setting::getValue('site_logo');
        if ($old && Storage::disk('public')->exists($old)) {
            Storage::disk('public')->delete($old);
        }

        $path = $request->file('logo')->store('branding', 'public');
        Setting::setValue('site_logo', $path);

        return back()->with('success', 'Logo aplikasi berhasil diperbarui.');
    }

    public function destroyLogo(): RedirectResponse
    {
        $old = Setting::getValue('site_logo');
        if ($old && Storage::disk('public')->exists($old)) {
            Storage::disk('public')->delete($old);
        }
        Setting::setValue('site_logo', '');

        return back()->with('success', 'Logo dikembalikan ke ikon bawaan.');
    }
}

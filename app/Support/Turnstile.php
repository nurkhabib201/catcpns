<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * Cloudflare Turnstile. Secret dari Setting Admin (terenkripsi di DB).
 * Kosong (local) = dilewati; bila secret diisi, token wajib lolos.
 */
class Turnstile
{
    public static function siteKey(): ?string
    {
        return AppSettings::get('turnstile_site_key');
    }

    public static function enabled(): bool
    {
        return AppSettings::hasSecret('turnstile_secret_key');
    }

    public static function verify(Request $request): bool
    {
        if (! self::enabled()) {
            return true; // belum dikonfigurasi (mis. XAMPP lokal)
        }

        $token = (string) $request->input('cf-turnstile-response', '');
        if ($token === '') {
            return false;
        }

        try {
            $response = Http::timeout(10)->asForm()->post(
                'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                [
                    'secret' => AppSettings::get('turnstile_secret_key'),
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ]
            );
        } catch (\Throwable) {
            return false;
        }

        return $response->successful() && $response->json('success') === true;
    }
}

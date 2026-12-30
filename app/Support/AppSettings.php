<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;

/**
 * Semua konfigurasi integrasi diatur Admin (bukan .env).
 * Secret disimpan terenkripsi (Crypt/APP_KEY) di tabel settings,
 * tidak pernah ditampilkan utuh lagi setelah disimpan.
 */
class AppSettings
{
    /** Kunci secret: wajib terenkripsi, masked di UI, dikecualikan dari backup. */
    public const SECRET_KEYS = [
        'google_client_secret',
        'turnstile_secret_key',
        'sumopod_api_key',
        'sumopod_webhook_token',
        'sumopod_webhook_secret',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        try {
            $value = Setting::getValue($key);
        } catch (\Throwable) {
            return $default;
        }
        if ($value === null || $value === '') {
            return $default;
        }
        if (in_array($key, self::SECRET_KEYS, true)) {
            try {
                return Crypt::decryptString($value);
            } catch (\Throwable) {
                return $default; // nilai lama/rusak: anggap belum diisi
            }
        }

        return $value;
    }

    public static function set(string $key, ?string $value): void
    {
        $value = trim((string) $value);
        if (in_array($key, self::SECRET_KEYS, true)) {
            // Kosong = jangan ubah secret yang sudah tersimpan.
            if ($value === '') {
                return;
            }
            $value = Crypt::encryptString($value);
        }
        Setting::setValue($key, $value);
    }

    public static function clearSecret(string $key): void
    {
        if (in_array($key, self::SECRET_KEYS, true)) {
            Setting::setValue($key, '');
        }
    }

    public static function hasSecret(string $key): bool
    {
        return filled(self::get($key));
    }

    public static function googleActive(): bool
    {
        return filled(self::get('google_client_id')) && self::hasSecret('google_client_secret');
    }

    public static function passkeyEnabled(): bool
    {
        return self::get('passkey_enabled', '1') === '1';
    }
}

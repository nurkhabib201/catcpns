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
        'smtp_password',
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

    /** Jeda iklan ujian: tiap N soal terjawab. Default 20, diatur Admin. */
    public static function adInterval(): int
    {
        $value = (int) self::get('adsense_ad_interval', '20');

        return max(5, min(100, $value ?: 20));
    }

    public static function adsenseClientId(): ?string
    {
        $id = trim((string) self::get('adsense_client_id'));

        return preg_match('/^ca-pub-\d+$/', $id) === 1 ? $id : null;
    }

    /** Slot per penempatan; kosong = pakai slot ujian sebagai cadangan. */
    public static function adsenseSlot(string $placement): ?string
    {
        $slot = trim((string) self::get('adsense_'.$placement.'_slot'));
        if ($slot === '') {
            $slot = trim((string) self::get('adsense_exam_slot'));
        }

        return preg_match('/^\d+$/', $slot) === 1 ? $slot : null;
    }

    /** SMTP reset password diatur Admin, bukan .env. */
    public static function smtpConfigured(): bool
    {
        $host = trim((string) self::get('smtp_host'));
        $port = (int) self::get('smtp_port', '0');
        $from = trim((string) self::get('smtp_from_address'));
        $username = trim((string) self::get('smtp_username'));
        $password = (string) self::get('smtp_password');

        if ($host === '' || $port < 1 || $port > 65535 || filter_var($from, FILTER_VALIDATE_EMAIL) === false) {
            return false;
        }

        // Auth SMTP harus sepasang: username + password, atau dua-duanya
        // kosong (relay lokal tanpa auth).
        return ($username === '') === ($password === '');
    }

    /** Pasang konfigurasi SMTP dari Setting Admin ke mailer Laravel. */
    public static function applySmtpConfig(): bool
    {
        if (! self::smtpConfigured()) {
            return false;
        }

        $encryption = strtolower(trim((string) self::get('smtp_encryption', 'tls')));
        $scheme = match ($encryption) {
            'ssl', 'smtps' => 'smtps',
            'none', 'plain' => 'smtp',
            default => null, // tls = STARTTLS (port 587)
        };

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.transport' => 'smtp',
            'mail.mailers.smtp.scheme' => $scheme,
            'mail.mailers.smtp.url' => null,
            'mail.mailers.smtp.host' => trim((string) self::get('smtp_host')),
            'mail.mailers.smtp.port' => (int) self::get('smtp_port'),
            'mail.mailers.smtp.username' => trim((string) self::get('smtp_username')) ?: null,
            'mail.mailers.smtp.password' => self::get('smtp_password'),
            'mail.mailers.smtp.timeout' => 15,
            'mail.from.address' => trim((string) self::get('smtp_from_address')),
            'mail.from.name' => trim((string) self::get('smtp_from_name')) ?: config('app.name', 'CATCPNS'),
        ]);

        try {
            app('mail.manager')->purge('smtp');
        } catch (\Throwable) {
            // Mailer belum pernah dibuat; konfigurasi di atas tetap dipakai.
        }

        return true;
    }

    public static function passkeyEnabled(): bool
    {
        return self::get('passkey_enabled', '1') === '1';
    }
}

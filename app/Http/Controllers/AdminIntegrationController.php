<?php

namespace App\Http\Controllers;

use App\Support\AppSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Semua aturan integrasi dipasang Admin di sini, bukan .env:
 * Google, Cloudflare Turnstile, Sumopod, AdSense, donasi, biometrik, SMTP.
 * Secret terenkripsi di DB dan tidak pernah ditampilkan utuh lagi.
 */
class AdminIntegrationController extends Controller
{
    /** Field non-secret (boleh tampil lagi). */
    private const PLAIN = [
        'google_client_id', 'google_redirect_uri',
        'turnstile_site_key',
        'sumopod_mode',
        'adsense_client_id', 'adsense_exam_slot', 'adsense_ad_interval',
        'adsense_landing_slot', 'adsense_dashboard_slot', 'adsense_result_slot',
        'donation_link', 'donation_message',
        'passkey_rp_id', 'passkey_rp_name',
        'smtp_host', 'smtp_port', 'smtp_encryption', 'smtp_username',
        'smtp_from_address', 'smtp_from_name',
    ];

    public function index(): View
    {
        $values = [];
        foreach (self::PLAIN as $key) {
            $values[$key] = AppSettings::get($key, '');
        }
        $values['google_redirect_uri'] = $values['google_redirect_uri'] ?: url('/auth/google/callback');
        $values['sumopod_mode'] = $values['sumopod_mode'] ?: 'sandbox';
        $values['passkey_rp_id'] = $values['passkey_rp_id'] ?: request()->getHost();
        $values['adsense_ad_interval'] = $values['adsense_ad_interval'] ?: '20';
        $values['smtp_port'] = $values['smtp_port'] ?: '587';
        $values['smtp_encryption'] = $values['smtp_encryption'] ?: 'tls';
        $values['smtp_from_name'] = $values['smtp_from_name'] ?: 'CATCPNS';

        $secretsSet = [];
        foreach (AppSettings::SECRET_KEYS as $key) {
            $secretsSet[$key] = AppSettings::hasSecret($key);
        }

        return view('admin.integrations', [
            'values' => $values,
            'secretsSet' => $secretsSet,
            'passkeyEnabled' => AppSettings::passkeyEnabled(),
            'webhookUrl' => url('/donasi/webhook'),
            'smtpConfigured' => AppSettings::smtpConfigured(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'google_client_id' => ['nullable', 'string', 'max:255'],
            'google_client_secret' => ['nullable', 'string', 'max:255'],
            'google_redirect_uri' => ['nullable', 'url', 'max:255'],
            'turnstile_site_key' => ['nullable', 'string', 'max:255'],
            'turnstile_secret_key' => ['nullable', 'string', 'max:255'],
            'sumopod_mode' => ['nullable', 'in:sandbox,live'],
            'sumopod_api_key' => ['nullable', 'string', 'max:255'],
            'sumopod_webhook_token' => ['nullable', 'string', 'max:255'],
            'sumopod_webhook_secret' => ['nullable', 'string', 'max:255'],
            'adsense_client_id' => ['nullable', 'string', 'max:64'],
            'adsense_exam_slot' => ['nullable', 'string', 'max:32'],
            'adsense_ad_interval' => ['nullable', 'integer', 'min:5', 'max:100'],
            'adsense_landing_slot' => ['nullable', 'string', 'max:32'],
            'adsense_dashboard_slot' => ['nullable', 'string', 'max:32'],
            'adsense_result_slot' => ['nullable', 'string', 'max:32'],
            'donation_link' => ['nullable', 'url', 'max:500'],
            'donation_message' => ['nullable', 'string', 'max:300'],
            'passkey_rp_id' => ['nullable', 'string', 'max:255'],
            'passkey_rp_name' => ['nullable', 'string', 'max:80'],
            'passkey_enabled' => ['nullable', 'boolean'],
            'smtp_host' => ['nullable', 'string', 'max:255'],
            'smtp_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'smtp_encryption' => ['nullable', 'in:tls,ssl,none'],
            'smtp_username' => ['nullable', 'string', 'max:255'],
            'smtp_password' => ['nullable', 'string', 'max:255'],
            'smtp_from_address' => ['nullable', 'email', 'max:255'],
            'smtp_from_name' => ['nullable', 'string', 'max:80'],
            'clear_secret' => ['nullable', 'array'],
            'clear_secret.*' => ['string'],
        ]);

        $link = trim((string) ($data['donation_link'] ?? ''));
        if ($link !== '' && ! str_starts_with($link, 'https://')
            && ! str_starts_with($link, 'http://localhost')
            && ! str_starts_with($link, 'http://127.0.0.1')) {
            return back()->withInput()->with('error', 'Link donasi harus diawali https://');
        }

        foreach (self::PLAIN as $key) {
            AppSettings::set($key, $data[$key] ?? '');
        }
        // Secret: kosong = tetap pakai yang tersimpan.
        foreach (AppSettings::SECRET_KEYS as $key) {
            AppSettings::set($key, $data[$key] ?? '');
        }
        foreach ((array) ($data['clear_secret'] ?? []) as $key) {
            AppSettings::clearSecret($key);
        }
        AppSettings::set('passkey_enabled', $request->boolean('passkey_enabled') ? '1' : '0');

        return back()->with('success', 'Pengaturan integrasi tersimpan. Secret tersimpan terenkripsi dan tidak ditampilkan lagi.');
    }
}

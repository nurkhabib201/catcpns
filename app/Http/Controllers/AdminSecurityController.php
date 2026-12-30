<?php

namespace App\Http\Controllers;

use App\Models\BlockedIp;
use App\Models\SecurityLog;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class AdminSecurityController extends Controller
{
    public function securityDashboard(): View
    {
        $ddosEnabled = Setting::getValue('sec_ddos_enabled', '1') === '1';
        $wafEnabled = Setting::getValue('sec_waf_enabled', '1') === '1';
        $ddosLimit = (int) Setting::getValue('sec_ddos_limit', '120');

        $hasBackup = count(File::glob(storage_path('app/backups/*.sql'))) > 0;
        $isHttps = request()->isSecure() || str_starts_with((string) config('app.url'), 'https://');
        $debugOff = ! config('app.debug');

        $checks = [
            [
                'name' => 'Anti-DDoS & Rate Limiter',
                'status' => $ddosEnabled,
                'desc' => "Membatasi maksimal {$ddosLimit} request/menit per IP dan memblokir otomatis IP pelaku flood.",
            ],
            [
                'name' => 'CSRF Protection (Anti-Cross-Site Request Forgery)',
                'status' => true,
                'desc' => 'Token CSRF aktif pada seluruh form login, registrasi, ujian, admin, dan profil.',
            ],
            [
                'name' => 'WAF (Anti-SQL Injection, XSS & Exploit Probe)',
                'status' => $wafEnabled,
                'desc' => 'Memblokir otomatis pola UNION SELECT, <script>, path traversal (../), dan probe /.env atau wp-admin.',
            ],
            [
                'name' => 'Anti-Ransomware (Backup Off-DB & Upload Guard)',
                'status' => $hasBackup,
                'desc' => $hasBackup
                    ? 'Cadangan database .sql tersedia & upload file dilindungi pemeriksaan payload binary/PHP.'
                    : 'Upload Guard aktif, namun belum ada file backup .sql. Buat backup di menu Backup & Restore.',
            ],
            [
                'name' => 'Security HTTP Headers',
                'status' => true,
                'desc' => 'X-Frame-Options, X-Content-Type-Options, X-XSS-Protection, dan Referrer-Policy aktif.',
            ],
            [
                'name' => 'Environment Production (APP_DEBUG=false)',
                'status' => $debugOff,
                'desc' => $debugOff
                    ? 'Mode debug nonaktif, stack trace aman tidak bocor ke publik.'
                    : 'Saat ini berjalan di mode lokal (APP_DEBUG=true). Matikan saat deploy ke server publik.',
            ],
        ];

        $passedChecks = collect($checks)->where('status', true)->count();
        $securityScore = (int) round(($passedChecks / count($checks)) * 100);

        $blockedIps = BlockedIp::orderByDesc('created_at')->get();
        $logs = SecurityLog::latest()->limit(30)->get();

        return view('admin.security', compact(
            'checks',
            'securityScore',
            'ddosEnabled',
            'wafEnabled',
            'ddosLimit',
            'blockedIps',
            'logs',
            'isHttps'
        ));
    }

    public function updateSecuritySettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sec_ddos_limit' => ['required', 'integer', 'min:30', 'max:1000'],
        ]);

        Setting::setValue('sec_ddos_enabled', $request->boolean('sec_ddos_enabled') ? '1' : '0');
        Setting::setValue('sec_waf_enabled', $request->boolean('sec_waf_enabled') ? '1' : '0');
        Setting::setValue('sec_ddos_limit', (string) $data['sec_ddos_limit']);

        return back()->with('success', 'Pengaturan Security Shield berhasil diperbarui.');
    }

    public function blockIp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ip_address' => ['required', 'ip'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        BlockedIp::updateOrCreate(
            ['ip_address' => $data['ip_address']],
            [
                'reason' => $data['reason'] ?: 'Diblokir manual oleh Admin',
                'blocked_by' => 'admin',
                'expires_at' => null,
                'is_active' => true,
            ]
        );
        Cache::forget("blocked_ip:{$data['ip_address']}");

        SecurityLog::create([
            'ip_address' => $data['ip_address'],
            'threat_type' => 'manual_block',
            'method' => 'ADMIN',
            'path' => '/admin/security/block-ip',
            'details' => $data['reason'] ?: 'Diblokir manual oleh Admin',
            'action_taken' => 'blocked',
        ]);

        return back()->with('success', "IP {$data['ip_address']} berhasil diblokir.");
    }

    public function unblockIp(BlockedIp $blockedIp): RedirectResponse
    {
        $ip = $blockedIp->ip_address;
        $blockedIp->delete();
        Cache::forget("blocked_ip:{$ip}");

        return back()->with('success', "Blokir untuk IP {$ip} berhasil dibuka.");
    }

    public function googleOAuthSettings(): View
    {
        $config = [
            'client_id' => Setting::getValue('google_client_id') ?: config('services.google.client_id', ''),
            'client_secret' => Setting::getValue('google_client_secret') ?: config('services.google.client_secret', ''),
            'redirect_uri' => Setting::getValue('google_redirect_uri') ?: url('/auth/google/callback'),
        ];

        return view('admin.google-oauth', compact('config'));
    }

    public function updateGoogleOAuthSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'google_client_id' => ['nullable', 'string', 'max:255'],
            'google_client_secret' => ['nullable', 'string', 'max:255'],
            'google_redirect_uri' => ['required', 'url', 'max:255'],
        ]);

        Setting::setValue('google_client_id', $data['google_client_id'] ?? '');
        Setting::setValue('google_client_secret', $data['google_client_secret'] ?? '');
        Setting::setValue('google_redirect_uri', $data['google_redirect_uri']);

        return back()->with('success', 'Pengaturan Google OAuth berhasil disimpan. Peserta sekarang bisa Daftar/Masuk dengan Google.');
    }
}

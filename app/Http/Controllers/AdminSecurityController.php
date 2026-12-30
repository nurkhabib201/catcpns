<?php

namespace App\Http\Controllers;

use App\Models\BlockedIp;
use App\Models\SecurityLog;
use App\Models\LoginLockout;
use App\Models\Setting;
use App\Support\SecurityMonitor;
use Illuminate\Support\Facades\Schema;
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
        $logs = SecurityLog::latest()->limit(50)->get();
        $today = now('Asia/Jakarta')->startOfDay();
        $todayCounts = SecurityLog::where('created_at', '>=', $today)
            ->selectRaw('threat_type, COUNT(*) as total')->groupBy('threat_type')
            ->pluck('total', 'threat_type');
        $summary = [
            'total' => (int) $todayCounts->sum(),
            'ddos' => (int) ($todayCounts['ddos_rate_limit'] ?? 0) + (int) ($todayCounts['request_spike'] ?? 0),
            'csrf' => (int) ($todayCounts['csrf_mismatch'] ?? 0),
            'injection' => (int) collect(['sql_injection','xss','path_traversal_lfi','command_injection','ssrf','xss_sqli_probe'])->sum(fn($k)=>(int)($todayCounts[$k] ?? 0)),
            'qris' => (int) collect($todayCounts)->filter(fn($v,$k)=>str_starts_with($k,'qris_'))->sum(),
            'login_failed' => (int) ($todayCounts['login_failed'] ?? 0),
            'lockout' => (int) ($todayCounts['login_lockout'] ?? 0),
            'integrity' => (int) ($todayCounts['file_integrity'] ?? 0) + (int) ($todayCounts['malicious_upload'] ?? 0),
        ];
        $chart = collect(range(6,0))->map(function ($daysAgo) {
            $day = now('Asia/Jakarta')->subDays($daysAgo);
            return ['label'=>$day->format('d M'),'total'=>SecurityLog::whereDate('created_at',$day)->count()];
        });
        $chartMax = max(1, $chart->max('total'));
        $lockouts = Schema::hasTable('login_lockouts')
            ? LoginLockout::where('locked_until','>',now())->orderBy('locked_until')->get() : collect();
        $integrity = SecurityMonitor::scanIntegrity(request());
        $loginMaxFailures = SecurityMonitor::maxFailures();
        $loginLockMinutes = SecurityMonitor::lockMinutes();
        $ddosBlockMinutes = SecurityMonitor::setting('sec_ddos_block_minutes',30,1,1440);

        return view('admin.security', compact(
            'checks',
            'securityScore',
            'ddosEnabled',
            'wafEnabled',
            'ddosLimit',
            'blockedIps',
            'logs',
            'isHttps','summary','chart','chartMax','lockouts','integrity','loginMaxFailures','loginLockMinutes','ddosBlockMinutes'
        ));
    }

    public function updateSecuritySettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sec_ddos_limit' => ['required', 'integer', 'min:30', 'max:1000'],
            'sec_ddos_block_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'sec_login_max_failures' => ['required', 'integer', 'min:3', 'max:20'],
            'sec_login_lock_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
        ]);

        Setting::setValue('sec_ddos_enabled', $request->boolean('sec_ddos_enabled') ? '1' : '0');
        Setting::setValue('sec_waf_enabled', $request->boolean('sec_waf_enabled') ? '1' : '0');
        Setting::setValue('sec_ddos_limit', (string) $data['sec_ddos_limit']);
        Setting::setValue('sec_ddos_block_minutes', (string) $data['sec_ddos_block_minutes']);
        Setting::setValue('sec_login_max_failures', (string) $data['sec_login_max_failures']);
        Setting::setValue('sec_login_lock_minutes', (string) $data['sec_login_lock_minutes']);

        return back()->with('success', 'Pengaturan Security Shield berhasil diperbarui.');
    }

    public function blockIp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ip_address' => ['required', 'ip'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $ipHash = SecurityMonitor::ipHash($data['ip_address']);
        BlockedIp::updateOrCreate(
            ['ip_hash' => $ipHash],
            [
                'ip_address' => SecurityMonitor::maskIp($data['ip_address']),
                'ip_masked' => SecurityMonitor::maskIp($data['ip_address']),
                'reason' => $data['reason'] ?: 'Diblokir manual oleh Admin',
                'blocked_by' => 'admin',
                'expires_at' => null,
                'is_active' => true,
            ]
        );
        Cache::forget("blocked_ip:{$ipHash}");

        SecurityLog::create([
            'ip_address' => SecurityMonitor::maskIp($data['ip_address']),
            'ip_hash' => $ipHash,
            'threat_type' => 'manual_block',
            'method' => 'ADMIN',
            'path' => '/admin/security/block-ip',
            'details' => $data['reason'] ?: 'Diblokir manual oleh Admin',
            'action_taken' => 'blocked',
        ]);

        return back()->with('success', 'IP berhasil diblokir.');
    }

    public function unblockIp(BlockedIp $blockedIp): RedirectResponse
    {
        $ipHash = $blockedIp->ip_hash;
        $blockedIp->delete();
        if ($ipHash) Cache::forget("blocked_ip:{$ipHash}");
        return back()->with('success', 'Blokir IP berhasil dibuka.');
    }

    public function unlockLogin(LoginLockout $lockout): RedirectResponse
    {
        $lockout->delete();
        return back()->with('success', 'Banned login berhasil dibuka.');
    }

    public function scanIntegrity(): RedirectResponse
    {
        $result = SecurityMonitor::scanIntegrity(request());
        $alerts = count($result['changed']) + count($result['missing']) + count($result['suspicious']);
        return back()->with($alerts ? 'error' : 'success', $alerts ? "Pindai selesai: {$alerts} file perlu diperiksa." : 'Pindai selesai: file inti aman.');
    }

    public function refreshIntegrityBaseline(): RedirectResponse
    {
        SecurityMonitor::scanIntegrity(request(), true);
        return back()->with('success', 'Baseline integritas file diperbarui.');
    }

    public function googleOAuthSettings(): RedirectResponse
    {
        return redirect()->route('admin.integrations');
    }

    public function updateGoogleOAuthSettings(Request $request): RedirectResponse
    {
        return redirect()->route('admin.integrations');
    }
}

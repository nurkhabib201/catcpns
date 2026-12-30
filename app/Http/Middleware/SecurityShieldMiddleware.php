<?php

namespace App\Http\Middleware;

use App\Models\BlockedIp;
use App\Models\SecurityLog;
use App\Models\Setting;
use App\Support\SecurityMonitor;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class SecurityShieldMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip() ?: '127.0.0.1';
        $ipHash = SecurityMonitor::ipHash($ip);
        // Webhook Sumopod sah diverifikasi signature/token di controller; jangan
        // diblokir rate-limit/WAF agar notifikasi pembayaran tidak hilang.
        $isWebhook = $request->is('donasi/webhook');

        try {
            // 1. Cek IP yang diblokir (di-cache 60 detik per IP agar cepat)
            $blocked = $isWebhook ? null : Cache::remember("blocked_ip:{$ipHash}", 60, function () use ($ip, $ipHash) {
                return BlockedIp::where('ip_hash', $ipHash)->orWhere('ip_address', $ip)->first();
            });
            if ($blocked && $blocked->isCurrentlyBlocked()) {
                return response()->view('errors.blocked', [
                    'ip' => SecurityMonitor::maskIp($ip),
                    'reason' => $blocked->reason,
                    'expiresAt' => $blocked->expires_at,
                ], 403);
            }

            $ddosEnabled = Setting::getValue('sec_ddos_enabled', '1') === '1';
            $wafEnabled = Setting::getValue('sec_waf_enabled', '1') === '1';
            $ddosLimit = (int) Setting::getValue('sec_ddos_limit', '120');
        } catch (\Throwable $e) {
            $ddosEnabled = false;
            $wafEnabled = true;
            $ddosLimit = 120;
        }

        // 2. Anti-DDoS / Rate Limiting per IP
        if ($ddosEnabled && ! $isWebhook && ! app()->runningUnitTests()) {
            $key = 'ddos:'.$ipHash;
            if (RateLimiter::tooManyAttempts($key, max(30, $ddosLimit))) {
                if (Cache::add('sec_spike:'.$ipHash.':'.now()->format('YmdHi'), 1, 60)) {
                    SecurityMonitor::record($request, 'request_spike', 'Lonjakan request melewati '.$ddosLimit.'/menit', 'rate_limited', 'high');
                }
                $this->recordAndBlock($ip, 'ddos_rate_limit', $request, 'Melebihi batas request per menit (indikasi DDoS / flood)', SecurityMonitor::setting('sec_ddos_block_minutes', 30, 1, 1440));

                return response('Too Many Requests — IP diblokir sementara oleh Security Shield.', 429);
            }
            RateLimiter::hit($key, 60);
        }

        // 3. WAF: Deteksi SQL Injection, XSS, Path Traversal & Probe Ransomware/Exploit
        if ($wafEnabled && ! $isWebhook) {
            $path = strtolower($request->path());
            $badPaths = ['.env', 'wp-admin', 'wp-login.php', 'phpmyadmin', 'xmlrpc.php', '.git/config', 'shell.php'];
            foreach ($badPaths as $bad) {
                if (str_contains($path, $bad)) {
                    $this->recordAndBlock($ip, 'exploit_probe', $request, "Akses mencurigakan ke path terlarang: {$path}", 60);

                    abort(403, 'Akses ditolak oleh Security Shield.');
                }
            }

            $rawInput = urldecode($request->getQueryString().' '.json_encode($request->except(['_token', 'password', 'password_confirmation', 'question_text', 'explanation', 'response'])));
            $patternGroups = [
                'sql_injection' => ['/\bunion\s+(all\s+)?select\b/i','/\b(select|insert|update|delete|drop|alter)\b[^;]{0,80}\b(from|into|table|where)\b/i','/(\bor\b|\band\b)\s+[\'\"]?\d+[\'\"]?\s*=\s*[\'\"]?\d+/i','/\b(benchmark|sleep|pg_sleep)\s*\(/i','/information_schema|load_file\s*\(|into\s+(out|dump)file/i'],
                'xss' => ['/<script\b[^>]*>/i','/javascript\s*:/i','/\bon(error|load|click|mouseover)\s*=/i','/<(iframe|svg|img)\b[^>]*(on\w+|src\s*=\s*[\'\"]?\s*javascript:)/i'],
                'path_traversal_lfi' => ['#\.\./#','#\.\.\\\\#','/(etc\/passwd|proc\/self|php:\/\/filter|file:\/\/)/i'],
                'command_injection' => ['/(;|\|\||&&|\$\(|`)\s*(cat|ls|id|whoami|wget|curl|bash|sh|powershell|cmd)\b/i','/\b(system|shell_exec|passthru|popen|proc_open)\s*\(/i'],
                'ssrf' => ['#https?://(localhost|127\.0\.0\.1|0\.0\.0\.0|10\.\d+\.\d+\.\d+|192\.168\.\d+\.\d+|172\.(1[6-9]|2\d|3[01])\.\d+\.\d+|169\.254\.169\.254|\[::1\])#i','/(metadata\.google\.internal|169\.254\.169\.254)/i'],
            ];
            foreach ($patternGroups as $type => $patterns) {
                foreach ($patterns as $pattern) {
                    if (preg_match($pattern, $rawInput)) {
                        $this->recordAndBlock($ip, $type, $request, 'Pola '.strtoupper(str_replace('_',' ',$type)).' terdeteksi dan diblokir', 60);
                        abort(403, 'Permintaan ditolak oleh Security Shield (WAF).');
                    }
                }
            }
            // Upload berbahaya: ekstensi executable / double extension / isi PHP.
            foreach ($request->allFiles() as $file) {
                $files = is_array($file) ? $file : [$file];
                foreach ($files as $upload) {
                    if (! $upload || ! method_exists($upload, 'getClientOriginalName')) continue;
                    $name = strtolower($upload->getClientOriginalName());
                    $badExt = preg_match('/\.(php\d*|phtml|phar|exe|dll|sh|bat|cmd|ps1|vbs|jsp|asp|aspx)(\.|$)/', $name);
                    $head = '';
                    try { $head = (string) @file_get_contents($upload->getRealPath(), false, null, 0, 512); } catch (\Throwable) {}
                    if ($badExt || str_contains($head, '<?php') || str_contains($head, '<script')) {
                        $this->recordAndBlock($ip, 'malicious_upload', $request, 'Upload berbahaya diblokir: '.basename($name), 60);
                        abort(403, 'Upload ditolak oleh Security Shield.');
                    }
                }
            }
        }

        /** @var Response $response */
        $response = $next($request);

        // 4. Security Headers (Anti-Clickjacking, MIME-sniffing, XSS, Referrer)
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        return $response;
    }

    private function recordAndBlock(string $ip, string $threatType, Request $request, string $details, int $minutes): void
    {
        try {
            SecurityMonitor::record($request, $threatType, $details, 'auto_blocked', 'high');
            $ipHash = SecurityMonitor::ipHash($ip);
            BlockedIp::updateOrCreate(
                ['ip_hash' => $ipHash],
                [
                    'ip_address' => SecurityMonitor::maskIp($ip),
                    'ip_masked' => SecurityMonitor::maskIp($ip),
                    'reason' => $details,
                    'blocked_by' => 'auto',
                    'expires_at' => now()->addMinutes($minutes),
                    'is_active' => true,
                ]
            );
            Cache::forget("blocked_ip:{$ipHash}");
        } catch (\Throwable $e) {
            // Tabel belum migrate: jangan jatuhkan request.
        }
    }
}

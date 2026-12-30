<?php

namespace App\Http\Middleware;

use App\Models\BlockedIp;
use App\Models\SecurityLog;
use App\Models\Setting;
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

        try {
            // 1. Cek IP yang diblokir (di-cache 60 detik per IP agar cepat)
            $blocked = Cache::remember("blocked_ip:{$ip}", 60, function () use ($ip) {
                return BlockedIp::where('ip_address', $ip)->first();
            });
            if ($blocked && $blocked->isCurrentlyBlocked()) {
                return response()->view('errors.blocked', [
                    'ip' => $ip,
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
        if ($ddosEnabled && ! app()->runningUnitTests()) {
            $key = 'ddos:'.$ip;
            if (RateLimiter::tooManyAttempts($key, max(30, $ddosLimit))) {
                $this->recordAndBlock($ip, 'ddos_rate_limit', $request, 'Melebihi batas request per menit (indikasi DDoS / flood)', 30);

                return response('Too Many Requests — IP diblokir sementara oleh Security Shield.', 429);
            }
            RateLimiter::hit($key, 60);
        }

        // 3. WAF: Deteksi SQL Injection, XSS, Path Traversal & Probe Ransomware/Exploit
        if ($wafEnabled) {
            $path = strtolower($request->path());
            $badPaths = ['.env', 'wp-admin', 'wp-login.php', 'phpmyadmin', 'xmlrpc.php', '.git/config', 'shell.php'];
            foreach ($badPaths as $bad) {
                if (str_contains($path, $bad)) {
                    $this->recordAndBlock($ip, 'exploit_probe', $request, "Akses mencurigakan ke path terlarang: {$path}", 60);

                    abort(403, 'Akses ditolak oleh Security Shield.');
                }
            }

            $rawInput = urldecode($request->getQueryString().' '.json_encode($request->except(['_token', 'password', 'password_confirmation', 'question_text', 'explanation'])));
            $patterns = [
                '/\bunion\s+all\s+select\b/i',
                '/\bunion\s+select\b/i',
                '/<script\b[^>]*>/i',
                '/javascript\s*:/i',
                '/\.\.\//',
                '/\b(benchmark|sleep)\s*\(\s*\d+\s*\)/i',
            ];

            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $rawInput)) {
                    $this->recordAndBlock($ip, 'xss_sqli_probe', $request, 'Terdeteksi pola injeksi (SQLi / XSS / Traversal) pada parameter request', 60);

                    abort(403, 'Permintaan ditolak oleh Security Shield (WAF).');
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
            SecurityLog::create([
                'ip_address' => $ip,
                'threat_type' => $threatType,
                'method' => $request->method(),
                'path' => '/'.$request->path(),
                'user_agent' => substr((string) $request->userAgent(), 0, 250),
                'details' => $details,
                'action_taken' => 'auto_blocked',
            ]);

            BlockedIp::updateOrCreate(
                ['ip_address' => $ip],
                [
                    'reason' => $details,
                    'blocked_by' => 'auto',
                    'expires_at' => now()->addMinutes($minutes),
                    'is_active' => true,
                ]
            );

            Cache::forget("blocked_ip:{$ip}");
        } catch (\Throwable $e) {
            // Ignore logging errors if tables are not yet migrated
        }
    }
}

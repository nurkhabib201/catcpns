<?php

namespace App\Support;

use App\Models\User;
use App\Models\VisitorVisit;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Throwable;

class VisitorStats
{
    public const TIMEZONE = 'Asia/Jakarta';

    /** Catat 1 pengunjung unik per hari. IP mentah tidak pernah disimpan. */
    public static function record(Request $request): bool
    {
        if (! self::shouldTrack($request)) {
            return false;
        }

        try {
            if (! Schema::hasTable('visitor_visits')) {
                return false;
            }

            $now = CarbonImmutable::now(self::TIMEZONE);
            $key = (string) config('app.key', 'catcpns-visitor');
            $hash = hash_hmac(
                'sha256',
                ($request->ip() ?? '').'|'.mb_substr((string) $request->userAgent(), 0, 500),
                $key
            );

            return VisitorVisit::query()->insertOrIgnore([
                'visitor_hash' => $hash,
                'visited_on' => $now->toDateString(),
                'first_seen_at' => $now->setTimezone(config('app.timezone', 'UTC')),
                'created_at' => now(),
                'updated_at' => now(),
            ]) > 0;
        } catch (Throwable) {
            // Statistik tidak boleh membuat halaman gagal dibuka,
            // termasuk sebelum migrasi dijalankan di server.
            return false;
        }
    }

    public static function shouldTrack(Request $request): bool
    {
        if (! $request->isMethod('GET') || $request->ajax() || $request->expectsJson()) {
            return false;
        }

        $path = trim($request->path(), '/');
        $excludedPrefixes = [
            'api', 'up', 'admin', 'bank-soal', 'questions',
            'donasi/webhook', 'donasi/status', 'passkey', 'auth/google',
            'vendor', 'css', 'js', 'images', 'img', 'storage', 'build',
        ];
        foreach ($excludedPrefixes as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
                return false;
            }
        }

        if (preg_match('/\.(?:css|js|mjs|map|json|xml|txt|ico|png|jpe?g|gif|webp|svg|woff2?|ttf|eot|pdf|zip)$/i', $path)) {
            return false;
        }

        $ua = (string) $request->userAgent();
        if ($ua === '' || preg_match('/bot|crawler|spider|slurp|bingpreview|facebookexternalhit|whatsapp|telegram|discordbot|headless|lighthouse|pagespeed|pingdom|uptimerobot|curl|wget|python-requests|go-http-client/i', $ua)) {
            return false;
        }

        return true;
    }

    /**
     * Hari ini adalah bagian dari bulan ini, dan bulan ini bagian dari
     * tahun ini. Orang yang datang lagi di hari berbeda dihitung lagi
     * pada hari itu, jadi ketiga angka selalu saling terkait.
     *
     * @return array{today:int,month:int,year:int,total:int}
     */
    public static function counts(?CarbonImmutable $now = null): array
    {
        $now ??= CarbonImmutable::now(self::TIMEZONE);

        try {
            if (! Schema::hasTable('visitor_visits')) {
                return ['today' => 0, 'month' => 0, 'year' => 0, 'total' => 0];
            }

            return [
                'today' => VisitorVisit::whereDate('visited_on', $now->toDateString())->count(),
                'month' => VisitorVisit::whereBetween('visited_on', [
                    $now->startOfMonth()->toDateString(),
                    $now->endOfMonth()->toDateString(),
                ])->count(),
                'year' => VisitorVisit::whereBetween('visited_on', [
                    $now->startOfYear()->toDateString(),
                    $now->endOfYear()->toDateString(),
                ])->count(),
                'total' => VisitorVisit::count(),
            ];
        } catch (Throwable) {
            return ['today' => 0, 'month' => 0, 'year' => 0, 'total' => 0];
        }
    }

    /**
     * Pendaftaran peserta per periode (tanggal Asia/Jakarta) + total akun.
     *
     * @return array{today:int,month:int,year:int,participants:int,admins:int,total:int}
     */
    public static function accountCounts(?CarbonImmutable $now = null): array
    {
        $now ??= CarbonImmutable::now(self::TIMEZONE);
        $appTimezone = config('app.timezone', 'UTC');

        $range = fn (CarbonImmutable $start, CarbonImmutable $end): array => [
            $start->setTimezone($appTimezone),
            $end->setTimezone($appTimezone),
        ];

        $participants = fn () => User::query()->where('role', 'client');

        return [
            'today' => $participants()->whereBetween('created_at', $range($now->startOfDay(), $now->endOfDay()))->count(),
            'month' => $participants()->whereBetween('created_at', $range($now->startOfMonth(), $now->endOfMonth()))->count(),
            'year' => $participants()->whereBetween('created_at', $range($now->startOfYear(), $now->endOfYear()))->count(),
            'participants' => $participants()->count(),
            'admins' => User::query()->where('role', 'admin')->count(),
            'total' => User::query()->count(),
        ];
    }
}

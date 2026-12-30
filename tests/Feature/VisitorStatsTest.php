<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VisitorVisit;
use App\Support\VisitorStats;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Tests\TestCase;

class VisitorStatsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_counts_are_nested_today_inside_month_inside_year(): void
    {
        $now = CarbonImmutable::create(2026, 12, 30, 12, 0, 0, 'Asia/Jakarta');

        foreach ([
            '2026-12-30', // hari ini
            '2026-12-30',
            '2026-12-01', // bulan ini
            '2026-01-15', // tahun ini
            '2025-12-31', // tahun lalu: hanya total
        ] as $i => $date) {
            VisitorVisit::create([
                'visitor_hash' => hash('sha256', 'visitor-'.$i),
                'visited_on' => $date,
            ]);
        }

        $this->assertSame(
            ['today' => 2, 'month' => 3, 'year' => 4, 'total' => 5],
            VisitorStats::counts($now)
        );
    }

    public function test_same_visitor_counted_once_per_day_and_bots_ignored(): void
    {
        $request = Request::create('/', 'GET', server: [
            'REMOTE_ADDR' => '203.0.113.10',
            'HTTP_USER_AGENT' => 'Mozilla/5.0 (Linux; Android 16) Chrome/140 Mobile',
        ]);

        $this->assertTrue(VisitorStats::record($request));
        $this->assertFalse(VisitorStats::record($request));
        $this->assertSame(1, VisitorVisit::count());
        $this->assertStringNotContainsString('203.0.113.10', VisitorVisit::first()->visitor_hash);

        $bot = Request::create('/', 'GET', server: [
            'REMOTE_ADDR' => '203.0.113.11',
            'HTTP_USER_AGENT' => 'Googlebot/2.1',
        ]);
        $this->assertFalse(VisitorStats::record($bot));

        foreach (['/css/app.css', '/api/pos/ping', '/donasi/webhook', '/donasi/status/ABC', '/up'] as $path) {
            $ignored = Request::create($path, 'GET', server: [
                'REMOTE_ADDR' => '203.0.113.12',
                'HTTP_USER_AGENT' => 'Mozilla/5.0 Chrome/140',
            ]);
            $this->assertFalse(VisitorStats::shouldTrack($ignored), $path);
        }
    }

    public function test_footer_and_admin_dashboard_show_visitor_and_account_stats(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['role' => 'client']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Pengunjung Hari ini')
            ->assertSee('Bulan ini')
            ->assertSee('Tahun ini');

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Pengunjung')
            ->assertSee('Peserta Daftar')
            ->assertSee('Total akun')
            ->assertSee('Akun peserta');
    }

    public function test_account_counts_use_jakarta_periods(): void
    {
        $now = CarbonImmutable::create(2026, 12, 30, 12, 0, 0, 'Asia/Jakarta');
        $utc = fn (string $jakarta) => CarbonImmutable::parse($jakarta, 'Asia/Jakarta')->setTimezone('UTC');

        User::factory()->create(['role' => 'client', 'created_at' => $utc('2026-12-30 00:30:00')]);
        User::factory()->create(['role' => 'client', 'created_at' => $utc('2026-12-02 10:00:00')]);
        User::factory()->create(['role' => 'client', 'created_at' => $utc('2026-02-02 10:00:00')]);
        User::factory()->create(['role' => 'admin', 'created_at' => $utc('2026-12-30 01:00:00')]);

        $counts = VisitorStats::accountCounts($now);

        // Database tes bisa sudah berisi akun lain, jadi cek minimalnya.
        $this->assertGreaterThanOrEqual(1, $counts['today']);
        $this->assertGreaterThanOrEqual(2, $counts['month']);
        $this->assertGreaterThanOrEqual(3, $counts['year']);
        $this->assertSame($counts['participants'] + $counts['admins'], $counts['total']);
    }
}

<?php

namespace Tests\Feature;

use App\Models\ExamSession;
use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CpnsSimulationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_landing_page_displays_alur_and_package_stats(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('4 Langkah Mudah Latihan SKD CPNS');
        $response->assertSee('310 Paket');
        $response->assertSee('10.100 Soal');
        $response->assertSee('27 Desember 2026');
        $response->assertSee('Semua Paket, Semua Fitur. Gratis.');
        $response->assertDontSee('Pejuang SKD');
        $response->assertDontSee('Komplit Pro');
        $response->assertDontSee('Rp35.000');
    }

    public function test_register_and_login_pages_show_google_oauth_button(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Daftar dengan Google');

        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk dengan Google');
    }

    public function test_seeded_packages_and_questions_match_requirements(): void
    {
        $this->assertEquals(10, Package::where('category', 'SKD')->count());
        $this->assertEquals(100, Package::where('category', 'TWK')->count());
        $this->assertEquals(100, Package::where('category', 'TIU')->count());
        $this->assertEquals(100, Package::where('category', 'TKP')->count());
        $this->assertGreaterThanOrEqual(10000, \App\Models\Question::count());

        foreach (Package::withCount('questions')->get() as $package) {
            $expectedCount = $package->category === 'SKD' ? 110 : 30;
            $this->assertEquals($expectedCount, $package->questions_count, "Package {$package->title} should have {$expectedCount} questions");
        }
    }

    public function test_user_can_register_logout_login_and_complete_exam(): void
    {
        // 1. Register
        $res = $this->post('/register', [
            'name' => 'Test Peserta',
            'email' => 'testpeserta@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);
        $res->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        // 2. Logout
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        // 3. Login
        $this->post('/login', [
            'email' => 'testpeserta@example.com',
            'password' => 'secret123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        // 4. Start a TWK package exam
        $package = Package::where('category', 'TWK')->firstOrFail();
        $startRes = $this->post("/packages/{$package->id}/start", ['mode' => 'timed']);
        $session = ExamSession::where('user_id', auth()->id())->latest('id')->firstOrFail();
        $startRes->assertRedirect("/exam/{$session->id}");

        // 5. Save answer for question 1 (soal hasil undian sesi ini)
        $q1 = $session->answers()->orderBy('position')->firstOrFail()->question;
        $this->postJson("/exam/{$session->id}/answer", [
            'question_id' => $q1->id,
            'selected_option' => $q1->correct_option,
            'is_doubtful' => false,
        ])->assertOk()->assertJson(['ok' => true, 'answered_count' => 1]);

        // 6. Finish exam and view result + ranking + pembahasan
        $this->post("/exam/{$session->id}/finish")->assertRedirect("/exam/{$session->id}/result");
        $this->get("/exam/{$session->id}/result")
            ->assertOk()
            ->assertSee('Pembahasan Lengkap (30 Soal)')
            ->assertSee('Peringkat Paket Ini')
            ->assertSee('Benar (+5)')
            ->assertSee('Salah (0)');

        // 7. Timed-only: packages page must not show unlimited "Santai" mode, and /ranking loads
        $this->get('/packages?category=TWK')
            ->assertOk()
            ->assertDontSee('Tanpa batas waktu');

        $this->get('/ranking')
            ->assertOk()
            ->assertSee('Peringkat Peserta');

        // 8. Participant can change their display name
        $this->put('/profile', ['name' => 'Andi Wijaya CPNS'])
            ->assertRedirect();
        $this->assertDatabaseHas('users', [
            'email' => 'testpeserta@example.com',
            'name' => 'Andi Wijaya CPNS',
        ]);
    }

    public function test_admin_and_client_roles_and_sidebar_accordion(): void
    {
        $admin = User::where('email', 'admin@simulasicpns.test')->firstOrFail();
        $client = User::where('email', 'peserta@simulasicpns.test')->firstOrFail();

        // Client sees "Mengerjakan Soal" sidebar accordion & cannot access admin routes
        $this->actingAs($client)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Mengerjakan Soal')
            ->assertSee('sidebar-toggle-btn')
            ->assertSee('data-bs-parent="#sidebar-accordion"', false);

        $this->actingAs($client)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($client)->get('/bank-soal')->assertForbidden();

        // Admin redirects from /dashboard to /admin/dashboard and can access bank-soal
        $this->actingAs($admin)->get('/dashboard')->assertRedirect('/admin/dashboard');
        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Admin CATCPNS')
            ->assertSee('Manajemen Soal');
        $this->actingAs($admin)->get('/bank-soal')->assertOk();
    }

    public function test_skd_combined_package_evaluates_three_subtests_passing_grades(): void
    {
        $client = User::where('email', 'peserta@simulasicpns.test')->firstOrFail();
        $skd = Package::where('category', 'SKD')->firstOrFail();

        $this->assertEquals(100, $skd->duration_minutes);
        $this->assertEquals(110, $skd->questions()->count());

        $this->actingAs($client)->post("/packages/{$skd->id}/start");
        $session = ExamSession::where('user_id', $client->id)->where('package_id', $skd->id)->latest('id')->firstOrFail();

        // Jawab seluruh soal dengan jawaban terbaik agar memenuhi PG semua subtes (TWK 150, TIU 175, TKP 225)
        foreach ($skd->questions as $q) {
            $bestOption = $q->correct_option;
            if (! $bestOption) {
                $scores = ['A' => $q->score_a, 'B' => $q->score_b, 'C' => $q->score_c, 'D' => $q->score_d, 'E' => $q->score_e];
                arsort($scores);
                $bestOption = array_key_first($scores);
            }

            $this->actingAs($client)->postJson("/exam/{$session->id}/answer", [
                'question_id' => $q->id,
                'selected_option' => $bestOption,
            ])->assertOk();
        }

        $this->actingAs($client)->post("/exam/{$session->id}/finish")->assertRedirect("/exam/{$session->id}/result");
        $session->refresh();

        $this->assertEquals(150, $session->twk_score);
        $this->assertEquals(175, $session->tiu_score);
        $this->assertEquals(225, $session->tkp_score);
        $this->assertEquals(550, $session->total_score);
        $this->assertTrue($session->twk_passed);
        $this->assertTrue($session->tiu_passed);
        $this->assertTrue($session->tkp_passed);
        $this->assertTrue($session->is_passed);

        $this->actingAs($client)
            ->get("/exam/{$session->id}/result")
            ->assertOk()
            ->assertSee('Memenuhi Passing Grade SKD (3 Subtes)')
            ->assertSee('150')
            ->assertSee('175')
            ->assertSee('225');
    }

    public function test_admin_backup_list_and_all_features_are_free(): void
    {
        $admin = User::where('email', 'admin@simulasicpns.test')->firstOrFail();
        $client = User::where('email', 'peserta@simulasicpns.test')->firstOrFail();

        $this->actingAs($admin)->get('/admin/backups')->assertOk()->assertSee('Daftar File Backup Database');
        $this->actingAs($admin)->post('/admin/backups')->assertRedirect();

        $backupFiles = glob(storage_path('app/backups/backup_*.sql'));
        $this->assertNotEmpty($backupFiles, 'Backup .sql file should be created');
        foreach ($backupFiles as $f) {
            @unlink($f);
        }

        // Tidak ada checkout/upgrade berbayar lagi.
        $this->actingAs($client)->get('/dashboard')
            ->assertOk()
            ->assertDontSee('Upgrade Akses');
        $this->actingAs($client)->get('/checkout')->assertNotFound();
        $this->actingAs($client)->get('/packages?category=SKD')->assertOk();
    }

    public function test_ad_break_every_20_questions_pauses_timer(): void
    {
        $client = User::where('email', 'peserta@simulasicpns.test')->firstOrFail();
        $package = Package::where('category', 'TWK')->firstOrFail();

        $this->actingAs($client)->post("/packages/{$package->id}/start");
        $session = ExamSession::where('user_id', $client->id)
            ->where('package_id', $package->id)
            ->latest('id')->firstOrFail();

        // Belum 20 soal: jeda ditolak.
        $this->actingAs($client)
            ->postJson("/exam/{$session->id}/ad-break/start")
            ->assertStatus(422);

        // 10 soal saja belum cukup (dulu milestone-nya 10, sekarang 20).
        foreach ($package->questions()->orderBy('number')->take(10)->get() as $q) {
            $this->actingAs($client)->postJson("/exam/{$session->id}/answer", [
                'question_id' => $q->id,
                'selected_option' => 'A',
            ])->assertOk();
        }
        $this->actingAs($client)
            ->postJson("/exam/{$session->id}/ad-break/start")
            ->assertStatus(422);

        foreach ($package->questions()->orderBy('number')->skip(10)->take(10)->get() as $q) {
            $this->actingAs($client)->postJson("/exam/{$session->id}/answer", [
                'question_id' => $q->id,
                'selected_option' => 'A',
            ])->assertOk();
        }

        $expiresBefore = $session->fresh()->expires_at;
        $this->actingAs($client)
            ->postJson("/exam/{$session->id}/ad-break/start")
            ->assertOk()->assertJson(['ok' => true]);
        $this->assertNotNull($session->fresh()->ad_break_started_at);

        // Selama jeda, jawaban tidak bisa diubah.
        $q21 = $package->questions()->orderBy('number')->skip(20)->firstOrFail();
        $this->actingAs($client)->postJson("/exam/{$session->id}/answer", [
            'question_id' => $q21->id,
            'selected_option' => 'A',
        ])->assertStatus(422);

        $this->travel(60)->seconds();
        $this->actingAs($client)
            ->postJson("/exam/{$session->id}/ad-break/end")
            ->assertOk()
            ->assertJson(['ok' => true, 'ad_breaks' => 1, 'paused_seconds' => 60]);

        $session->refresh();
        $this->assertNull($session->ad_break_started_at);
        $this->assertEquals(60, $expiresBefore->diffInSeconds($session->expires_at, false));
    }

    public function test_security_advisor_blocks_attack_ip_and_admin_configures_google_oauth(): void
    {
        $admin = User::where('email', 'admin@simulasicpns.test')->firstOrFail();

        // 1. Admin configures Google OAuth from dashboard (not .env)
        $this->actingAs($admin)->get('/admin/google-oauth')->assertOk()->assertSee('Google Client ID');
        $this->actingAs($admin)->put('/admin/google-oauth', [
            'google_client_id' => '799941313121-510o4qbtpcobh0k8lnd8mng1gbos3lr0.apps.googleusercontent.com',
            'google_client_secret' => 'demo-secret-123',
            'google_redirect_uri' => 'http://localhost/auth/google/callback',
        ])->assertRedirect();

        $this->assertEquals(
            '799941313121-510o4qbtpcobh0k8lnd8mng1gbos3lr0.apps.googleusercontent.com',
            \App\Models\Setting::getValue('google_client_id')
        );

        // Verify /auth/google as guest sends exact active redirect_uri
        auth()->logout();
        $oauthRes = $this->get('http://127.0.0.1:8000/auth/google');
        $oauthRes->assertStatus(302);
        $this->assertStringContainsString(
            'redirect_uri=' . urlencode('http://127.0.0.1:8000/auth/google/callback'),
            (string) $oauthRes->headers->get('Location')
        );

        // 2. Security Advisor dashboard loads for admin
        $this->actingAs($admin)->get('/admin/security')
            ->assertOk()
            ->assertSee('Security Advisor Dashboard')
            ->assertSee('Anti-DDoS');

        // 3. Simulated SQLi/XSS probe from attacker IP auto-blocks that IP
        $attackerServer = ['REMOTE_ADDR' => '203.0.113.99'];
        $this->withServerVariables($attackerServer)
            ->get('/?q=<script>alert(1)</script>')
            ->assertStatus(403);

        $this->assertDatabaseHas('blocked_ips', [
            'ip_address' => '203.0.113.99',
            'is_active' => true,
        ]);

        // Subsequent request from attacker IP is immediately blocked with 403
        $this->withServerVariables($attackerServer)
            ->get('/')
            ->assertStatus(403)
            ->assertSee('403 — Akses Diblokir');
    }
}

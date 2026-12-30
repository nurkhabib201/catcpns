<?php

namespace Tests\Feature;

use App\Models\PasskeyCredential;
use App\Models\Setting;
use App\Models\User;
use App\Support\AppSettings;
use App\Support\WebAuthn;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthSecurityTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_settings_secret_encrypted_masked_and_admin_only(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $peserta = User::factory()->create(['role' => 'client']);

        $this->actingAs($peserta)->get('/admin/integrations')->assertForbidden();
        $this->actingAs($peserta)->put('/admin/integrations', [
            'google_client_secret' => 'rahasia',
        ])->assertForbidden();

        $this->actingAs($admin)->put('/admin/integrations', [
            'google_client_id' => 'client-id-test',
            'google_client_secret' => 'super-secret-value',
            'turnstile_site_key' => 'site-key-test',
            'turnstile_secret_key' => 'turnstile-secret-value',
            'passkey_enabled' => '1',
            'passkey_rp_id' => 'catcpns.mikaylatech.web.id',
        ])->assertRedirect();

        // Tersimpan terenkripsi, bukan teks asli
        $stored = Setting::where('key', 'google_client_secret')->value('value');
        $this->assertNotSame('super-secret-value', $stored);
        $this->assertStringNotContainsString('super-secret-value', (string) $stored);
        $this->assertSame('super-secret-value', AppSettings::get('google_client_secret'));

        // Tidak ditampilkan utuh lagi di halaman Admin
        $this->actingAs($admin)->get('/admin/integrations')
            ->assertOk()
            ->assertSee('client-id-test')
            ->assertDontSee('super-secret-value')
            ->assertDontSee('turnstile-secret-value');

        // Secret kosong saat simpan = tetap pakai yang lama
        $this->actingAs($admin)->put('/admin/integrations', [
            'google_client_id' => 'client-id-test',
            'google_client_secret' => '',
        ]);
        $this->assertSame('super-secret-value', AppSettings::get('google_client_secret'));
    }

    public function test_turnstile_required_when_secret_set_by_admin(): void
    {
        $user = User::factory()->create(['role' => 'client', 'password' => bcrypt('password123')]);
        AppSettings::set('turnstile_site_key', 'site-key-test');
        AppSettings::set('turnstile_secret_key', 'secret-test');

        Http::fake([
            'challenges.cloudflare.com/*' => Http::response(['success' => false]),
        ]);
        $this->post('/login', [
            'email' => $user->email, 'password' => 'password123',
            'cf-turnstile-response' => 'token-jelek',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        Http::fake([
            'challenges.cloudflare.com/*' => Http::response(['success' => true]),
        ]);
        $this->post('/login', [
            'email' => $user->email, 'password' => 'password123',
            'cf-turnstile-response' => 'token-bagus',
        ])->assertRedirect();
        $this->assertAuthenticatedAs($user);
    }

    public function test_passkey_one_click_login(): void
    {
        $user = User::factory()->create(['role' => 'client']);
        AppSettings::set('passkey_enabled', '1');
        AppSettings::set('passkey_rp_id', 'localhost');

        $key = openssl_pkey_new(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC]);
        $details = openssl_pkey_get_details($key);
        $credentialId = WebAuthn::b64urlEncode(random_bytes(16));
        PasskeyCredential::create([
            'user_id' => $user->id,
            'credential_id' => $credentialId,
            'public_key_pem' => WebAuthn::coseToPem([
                1 => 2, 3 => -7, -1 => 1,
                -2 => str_pad($details['ec']['x'], 32, "\x00", STR_PAD_LEFT),
                -3 => str_pad($details['ec']['y'], 32, "\x00", STR_PAD_LEFT),
            ]),
            'sign_count' => 0,
            'name' => 'Perangkat tes',
        ]);

        $options = $this->postJson('/passkey/login/options')->assertOk()->json();
        $clientJson = json_encode([
            'type' => 'webauthn.get',
            'challenge' => $options['challenge'],
            'origin' => 'http://localhost',
        ]);
        $authData = hash('sha256', 'localhost', true).chr(0x05).pack('N', 1);
        openssl_sign($authData.hash('sha256', $clientJson, true), $signature, $key, OPENSSL_ALGO_SHA256);

        $this->postJson('/passkey/login', [
            'id' => $credentialId,
            'response' => [
                'authenticatorData' => WebAuthn::b64urlEncode($authData),
                'clientDataJSON' => WebAuthn::b64urlEncode($clientJson),
                'signature' => WebAuthn::b64urlEncode($signature),
                'userHandle' => WebAuthn::b64urlEncode((string) $user->id),
            ],
        ])->assertOk()->assertJson(['ok' => true]);

        $this->assertAuthenticatedAs($user);
    }

    public function test_google_button_honest_when_not_configured(): void
    {
        AppSettings::set('google_client_id', '');
        AppSettings::clearSecret('google_client_secret');

        $this->get('/login')->assertOk()
            ->assertSee('Masuk dengan Google — belum aktif')
            ->assertSee('Masuk Biometrik')
            ->assertSee('passkey-fingerprint', false);
    }

    public function test_turnstile_widget_shows_on_login_when_site_key_set(): void
    {
        AppSettings::set('turnstile_site_key', 'site-key-login');

        $this->get('/login')->assertOk()
            ->assertSee('cf-turnstile', false)
            ->assertSee('data-sitekey="site-key-login"', false)
            ->assertSee('challenges.cloudflare.com/turnstile/v0/api.js', false)
            ->assertDontSee('Captcha Cloudflare belum aktif');
    }

    public function test_turnstile_placeholder_shows_locally_when_site_key_empty(): void
    {
        AppSettings::set('turnstile_site_key', '');
        AppSettings::clearSecret('turnstile_secret_key');

        foreach (['/login', '/register', '/forgot-password'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('turnstile-placeholder', false)
                ->assertSee('Captcha Cloudflare belum aktif — isi Site Key di Admin')
                ->assertDontSee('cf-turnstile', false);
        }
    }

    public function test_turnstile_placeholder_hidden_in_production_when_site_key_empty(): void
    {
        AppSettings::set('turnstile_site_key', '');
        AppSettings::clearSecret('turnstile_secret_key');
        app()->detectEnvironment(fn () => 'production');

        $this->get('/login')->assertOk()
            ->assertDontSee('turnstile-placeholder', false)
            ->assertDontSee('Captcha Cloudflare belum aktif')
            ->assertDontSee('cf-turnstile', false);
    }

    public function test_smtp_settings_admin_encrypted_and_applied(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->put('/admin/integrations', [
            'smtp_host' => 'smtp.gmail.com',
            'smtp_port' => 587,
            'smtp_encryption' => 'tls',
            'smtp_username' => 'pengirim@mikaylatech.web.id',
            'smtp_password' => 'app-password-rahasia',
            'smtp_from_address' => 'no-reply@mikaylatech.web.id',
            'smtp_from_name' => 'CATCPNS',
        ])->assertRedirect();

        $stored = Setting::where('key', 'smtp_password')->value('value');
        $this->assertStringNotContainsString('app-password-rahasia', (string) $stored);
        $this->assertTrue(AppSettings::smtpConfigured());
        $this->assertTrue(AppSettings::applySmtpConfig());
        $this->assertSame('smtp', config('mail.default'));
        $this->assertSame('smtp.gmail.com', config('mail.mailers.smtp.host'));
        $this->assertSame(587, config('mail.mailers.smtp.port'));
        $this->assertSame('no-reply@mikaylatech.web.id', config('mail.from.address'));

        $this->actingAs($admin)->get('/admin/integrations')->assertOk()
            ->assertSee('SMTP aktif')
            ->assertDontSee('app-password-rahasia');
    }

    public function test_forgot_password_honest_when_smtp_not_configured(): void
    {
        $user = User::factory()->create(['role' => 'client']);
        foreach (['smtp_host', 'smtp_username', 'smtp_from_address'] as $key) {
            AppSettings::set($key, '');
        }
        AppSettings::clearSecret('smtp_password');
        Notification::fake();

        $this->get('/forgot-password')->assertOk()
            ->assertSee('Email reset belum aktif');

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHasErrors('email');
        Notification::assertNothingSent();
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_forgot_password_sends_reset_email_when_smtp_configured(): void
    {
        $user = User::factory()->create(['role' => 'client']);
        AppSettings::set('smtp_host', 'smtp.gmail.com');
        AppSettings::set('smtp_port', '587');
        AppSettings::set('smtp_encryption', 'tls');
        AppSettings::set('smtp_username', 'pengirim@mikaylatech.web.id');
        AppSettings::set('smtp_password', 'app-password-test');
        AppSettings::set('smtp_from_address', 'no-reply@mikaylatech.web.id');
        AppSettings::set('smtp_from_name', 'CATCPNS');
        Notification::fake();

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('success');

        Notification::assertSentTo($user, ResetPassword::class);
    }
}

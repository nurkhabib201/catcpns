<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\Setting;
use App\Support\AppSettings;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DonationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_donation_page_public_and_shows_not_open_when_empty(): void
    {
        Setting::setValue('donation_link', '');
        AppSettings::clearSecret('sumopod_api_key');

        $this->get('/donasi')
            ->assertOk()
            ->assertSee('Donasi seikhlasnya')
            ->assertSee('Donasi belum dibuka')
            ->assertSee('Donasi QRIS belum aktif');
    }

    public function test_admin_can_set_donation_link_and_guest_cannot(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $peserta = User::factory()->create(['role' => 'peserta']);

        $this->actingAs($peserta)
            ->put('/admin/donasi', ['donation_link' => 'https://example.com/donasi'])
            ->assertForbidden();

        $this->actingAs($admin)
            ->put('/admin/donasi', ['donation_link' => 'https://example.com/donasi'])
            ->assertRedirect();

        $this->post('/logout');
        $this->get('/donasi')->assertOk()->assertSee('https://example.com/donasi', false);
    }

    public function test_qris_checkout_creates_payment_link_and_webhook_marks_paid(): void
    {
        AppSettings::set('sumopod_api_key', 'test-key');
        AppSettings::set('sumopod_mode', 'sandbox');
        AppSettings::set('sumopod_webhook_token', 'test-token');
        Http::fake([
            'api-pay-sandbox.sumopod.com/*' => Http::response([
                'payment_link_url' => 'https://pay.example.test/abc',
            ]),
        ]);

        $this->post('/donasi/qris', ['amount' => 10000, 'name' => 'Donatur'])
            ->assertRedirect('https://pay.example.test/abc');

        $donation = Donation::latest()->firstOrFail();
        $this->assertSame('pending', $donation->status);
        $this->assertStringStartsWith('CATCPNS-DONASI-', $donation->order_id);

        // Webhook tanpa token ditolak
        $this->postJson('/donasi/webhook', [
            'event_type' => 'payment.completed',
            'data' => ['order_id' => $donation->order_id, 'amount' => 10000],
        ])->assertUnauthorized();

        $this->postJson('/donasi/webhook', [
            'event_type' => 'payment.completed',
            'data' => ['order_id' => $donation->order_id, 'amount' => 10000, 'payment_id' => 'pay_1'],
        ], ['x-webhook-token' => 'test-token'])->assertOk();

        $this->assertSame('paid', $donation->fresh()->status);
        $this->getJson('/donasi/status/'.$donation->order_id)
            ->assertOk()->assertJsonPath('status', 'paid');
    }

    public function test_admin_can_mark_paid_manually_when_webhook_late(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $peserta = User::factory()->create(['role' => 'peserta']);
        $donation = Donation::create([
            'order_id' => 'CATCPNS-DONASI-TEST-1',
            'amount' => 10000,
            'status' => 'pending',
        ]);

        $this->actingAs($peserta)
            ->post('/admin/donasi/'.$donation->id.'/tandai-lunas')
            ->assertForbidden();
        $this->assertSame('pending', $donation->fresh()->status);

        $this->actingAs($admin)
            ->post('/admin/donasi/'.$donation->id.'/tandai-lunas')
            ->assertRedirect();
        $this->assertSame('paid', $donation->fresh()->status);
        $this->getJson('/donasi/status/'.$donation->order_id)
            ->assertOk()->assertJsonPath('status', 'paid');
    }
}

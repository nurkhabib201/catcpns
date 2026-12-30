<?php
namespace Tests\Feature;
use App\Models\Donation;
use App\Models\LoginLockout;
use App\Models\SecurityLog;
use App\Models\Setting;
use App\Models\User;
use App\Support\SecurityMonitor;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Tests\TestCase;
class SecurityDashboardTest extends TestCase {
 use DatabaseTransactions;
 public function test_login_banned_after_more_than_five_failures_and_admin_can_unlock(): void {
  Setting::setValue('sec_login_max_failures','5'); Setting::setValue('sec_login_lock_minutes','15');
  $user=User::factory()->create(['role'=>'client','password'=>bcrypt('benar123')]);
  for($i=0;$i<5;$i++) $this->post('/login',['email'=>$user->email,'password'=>'salah'])->assertSessionHasErrors('email');
  $this->assertNull(LoginLockout::first()?->locked_until);
  $this->post('/login',['email'=>$user->email,'password'=>'salah'])->assertSessionHasErrors('email');
  $lock=LoginLockout::first(); $this->assertNotNull($lock->locked_until); $this->assertSame(6,$lock->failures);
  $this->post('/login',['email'=>$user->email,'password'=>'benar123'])->assertSessionHasErrors('email'); $this->assertGuest();
  $admin=User::factory()->create(['role'=>'admin']);
  $this->actingAs($admin)->delete('/admin/security/unlock-login/'.$lock->id)->assertRedirect();
  $this->assertDatabaseCount('login_lockouts',0);
 }
 public function test_waf_categories_and_qris_forgery_are_logged_masked(): void {
  $this->get('/?q='.urlencode("1 UNION SELECT password FROM users"))->assertForbidden();
  $this->assertDatabaseHas('security_logs',['threat_type'=>'sql_injection']);
  $this->postJson('/donasi/webhook',['event_type'=>'payment.completed','data'=>['order_id'=>'CATCPNS-DONASI-X','amount'=>1000]])->assertUnauthorized();
  $this->assertDatabaseHas('security_logs',['threat_type'=>'qris_webhook_forgery']);
  $this->assertStringNotContainsString('127.0.0.1',SecurityLog::latest()->first()->ip_address);
 }
 public function test_qris_amount_tamper_blocked(): void {
  $this->post('/donasi/qris',['amount'=>1000,'status'=>'paid'])->assertSessionHas('error');
  $this->assertDatabaseHas('security_logs',['threat_type'=>'qris_tamper']);
 }
 public function test_security_dashboard_admin_only_and_shows_summary(): void {
  $admin=User::factory()->create(['role'=>'admin']); $client=User::factory()->create(['role'=>'client']);
  $this->actingAs($client)->get('/admin/security')->assertForbidden();
  $this->actingAs($admin)->get('/admin/security')->assertOk()->assertSee('Dashboard Keamanan')->assertSee('Bobol QRIS')->assertSee('Banned Login Aktif');
 }
}

<?php
namespace App\Support;
use App\Models\FileIntegrityBaseline;
use App\Models\LoginLockout;
use App\Models\SecurityLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class SecurityMonitor
{
 public static function setting(string $key, int $default, int $min, int $max): int {
  try { $v=(int)Setting::getValue($key,(string)$default); } catch (\Throwable) { $v=$default; }
  return max($min,min($max,$v?:$default));
 }
 public static function maxFailures(): int { return self::setting('sec_login_max_failures',5,3,20); }
 public static function lockMinutes(): int { return self::setting('sec_login_lock_minutes',15,1,1440); }
 public static function hash(string $value): string { return hash_hmac('sha256',$value,(string)config('app.key')); }
 public static function ipHash(?string $ip): string { return self::hash('ip:'.($ip?:'unknown')); }
 public static function maskIp(?string $ip): string {
  $ip=(string)$ip;
  if (filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_IPV4)) { $p=explode('.',$ip); return $p[0].'.'.$p[1].'.x.x'; }
  if (filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_IPV6)) { $p=explode(':',$ip); return implode(':',array_slice($p,0,2)).':…'; }
  return 'IP tersembunyi';
 }
 public static function maskAccount(string $account): string {
  $account=strtolower(trim($account));
  if (str_contains($account,'@')) { [$u,$d]=explode('@',$account,2); return substr($u,0,1).'***@'.$d; }
  return substr($account,0,2).'***';
 }
 public static function record(Request $request,string $type,string $details,string $action='blocked',string $severity='medium',?string $account=null): void {
  try {
   if (!Schema::hasTable('security_logs')) return;
   $data=['ip_address'=>self::maskIp($request->ip()),'threat_type'=>$type,'method'=>$request->method(),'path'=>'/'.ltrim($request->path(),'/'),'user_agent'=>substr((string)$request->userAgent(),0,250),'details'=>$details,'action_taken'=>$action];
   if (Schema::hasColumn('security_logs','ip_hash')) $data += ['ip_hash'=>self::ipHash($request->ip()),'account_hash'=>$account?self::hash('account:'.strtolower(trim($account))):null,'severity'=>$severity];
   SecurityLog::create($data);
  } catch (\Throwable) {}
 }
 private static function lockKey(string $account,?string $ip): string { return self::hash('login:'.strtolower(trim($account)).'|'.self::ipHash($ip)); }
 public static function lockedFor(Request $request,string $account): ?LoginLockout {
  try {
   if (!Schema::hasTable('login_lockouts')) return null;
   $row=LoginLockout::where('lock_key',self::lockKey($account,$request->ip()))->first();
   return $row && $row->remainingMinutes()>0 ? $row : null;
  } catch (\Throwable) { return null; }
 }
 /** Banned bila gagal > batas Admin (default >5), selama menit Admin (default 15). */
 public static function loginFailed(Request $request,string $account,string $method='password'): ?LoginLockout {
  try {
   if (!Schema::hasTable('login_lockouts')) return null;
   $row=LoginLockout::firstOrNew(['lock_key'=>self::lockKey($account,$request->ip())]);
   if ($row->locked_until && $row->locked_until->isPast()) { $row->failures=0; $row->locked_until=null; }
   if ($row->last_failed_at && $row->last_failed_at->lt(now()->subHour()) && !$row->remainingMinutes()) $row->failures=0;
   $row->fill(['account_hash'=>self::hash('account:'.strtolower(trim($account))),'account_masked'=>self::maskAccount($account),'ip_hash'=>self::ipHash($request->ip()),'ip_masked'=>self::maskIp($request->ip()),'method'=>$method,'failures'=>(int)$row->failures+1,'last_failed_at'=>now()]);
   $locked=$row->failures > self::maxFailures();
   if ($locked) $row->locked_until=now()->addMinutes(self::lockMinutes());
   $row->save();
   self::record($request,$locked?'login_lockout':'login_failed','Login '.$method.' gagal '.$row->failures.'x untuk '.self::maskAccount($account),$locked?'banned_temporarily':'counted',$locked?'high':'medium',$account);
   return $locked ? $row : null;
  } catch (\Throwable) { return null; }
 }
 public static function loginSucceeded(Request $request,string $account): void {
  try { if (Schema::hasTable('login_lockouts')) LoginLockout::where('lock_key',self::lockKey($account,$request->ip()))->delete(); } catch (\Throwable) {}
 }
 public static function coreFiles(): array {
  $files=['bootstrap/app.php','routes/web.php','public/index.php'];
  foreach (['app','public/js','public/css'] as $dir) {
   if (!File::isDirectory(base_path($dir))) continue;
   foreach (File::allFiles(base_path($dir)) as $f) {
    if (in_array(strtolower($f->getExtension()),['php','js','css'],true)) $files[]=str_replace('\\','/',$f->getRelativePathname() ? $dir.'/'.$f->getRelativePathname() : $dir.'/'.$f->getFilename());
   }
  }
  return array_values(array_unique($files));
 }
 public static function suspiciousUploads(): array {
  $found=[]; $bad=['php','phtml','phar','exe','dll','sh','bat','cmd','ps1','vbs','jsp','asp','aspx'];
  foreach (['storage/app/public','public/uploads','public/storage'] as $dir) {
   if (!File::isDirectory(base_path($dir))) continue;
   foreach (File::allFiles(base_path($dir)) as $f) if (in_array(strtolower($f->getExtension()),$bad,true)) $found[]=$dir.'/'.$f->getRelativePathname();
  }
  return array_slice(array_unique($found),0,100);
 }
 public static function scanIntegrity(?Request $request=null,bool $refreshBaseline=false): array {
  $result=['checked'=>0,'changed'=>[],'missing'=>[],'suspicious'=>self::suspiciousUploads(),'baseline_created'=>false];
  try {
   if (!Schema::hasTable('file_integrity_baselines')) return $result;
   foreach (self::coreFiles() as $path) {
    $full=base_path($path); $result['checked']++;
    $hash=File::exists($full)?hash_file('sha256',$full):null; $size=File::exists($full)?File::size($full):0;
    $row=FileIntegrityBaseline::where('path',$path)->first();
    if (!$row || $refreshBaseline) {
     FileIntegrityBaseline::updateOrCreate(['path'=>$path],['sha256'=>$hash,'size'=>$size,'status'=>$hash?'ok':'missing','checked_at'=>now()]);
     if (!$row) $result['baseline_created']=true;
     continue;
    }
    $status=!$hash?'missing':(hash_equals((string)$row->sha256,(string)$hash)?'ok':'changed');
    if ($status!=='ok') $result[$status][]=$path;
    $row->update(['status'=>$status,'checked_at'=>now()]);
   }
   $alerts=array_merge($result['changed'],$result['missing'],$result['suspicious']);
   if ($alerts && $request && Cache::add('sec_integrity_alert:'.date('Y-m-d').':'.md5(implode('|',$alerts)),1,86400)) {
    self::record($request,'file_integrity','Integritas file berubah/hilang atau upload mencurigakan: '.implode(', ',array_slice($alerts,0,10)),'alert_admin','high');
   }
  } catch (\Throwable) {}
  return $result;
 }
}

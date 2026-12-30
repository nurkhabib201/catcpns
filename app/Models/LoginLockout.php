<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LoginLockout extends Model {
 protected $fillable=['lock_key','account_hash','account_masked','ip_hash','ip_masked','method','failures','last_failed_at','locked_until'];
 protected function casts(): array { return ['last_failed_at'=>'datetime','locked_until'=>'datetime','failures'=>'integer']; }
 public function remainingMinutes(): int { return $this->locked_until && $this->locked_until->isFuture() ? max(1,(int)ceil(now()->diffInSeconds($this->locked_until)/60)) : 0; }
}

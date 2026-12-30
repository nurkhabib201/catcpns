<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class FileIntegrityBaseline extends Model {
 protected $fillable=['path','sha256','size','status','checked_at'];
 protected function casts(): array { return ['checked_at'=>'datetime','size'=>'integer']; }
}

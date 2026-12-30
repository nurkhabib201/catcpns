<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecurityLog extends Model
{
    protected $fillable = [
        'ip_address',
        'threat_type',
        'method',
        'path',
        'user_agent',
        'details',
        'action_taken','ip_hash','account_hash','severity',
    ];
}

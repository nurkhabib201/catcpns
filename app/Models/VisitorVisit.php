<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorVisit extends Model
{
    protected $fillable = ['visitor_hash', 'visited_on', 'first_seen_at'];

    protected function casts(): array
    {
        return [
            'visited_on' => 'date',
            'first_seen_at' => 'datetime',
        ];
    }
}

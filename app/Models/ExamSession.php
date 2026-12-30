<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamSession extends Model
{
    protected $fillable = [
        'user_id',
        'package_id',
        'mode',
        'status',
        'started_at',
        'expires_at',
        'finished_at',
        'total_score',
        'twk_score',
        'tiu_score',
        'tkp_score',
        'correct_count',
        'wrong_count',
        'unanswered_count',
        'is_passed',
        'twk_passed',
        'tiu_passed',
        'tkp_passed',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'expires_at' => 'datetime',
            'finished_at' => 'datetime',
            'total_score' => 'integer',
            'twk_score' => 'integer',
            'tiu_score' => 'integer',
            'tkp_score' => 'integer',
            'correct_count' => 'integer',
            'wrong_count' => 'integer',
            'unanswered_count' => 'integer',
            'is_passed' => 'boolean',
            'twk_passed' => 'boolean',
            'tiu_passed' => 'boolean',
            'tkp_passed' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class);
    }

    public function isExpired(): bool
    {
        return $this->mode === 'timed'
            && $this->expires_at !== null
            && now()->greaterThanOrEqualTo($this->expires_at);
    }

    public function durationFormatted(): string
    {
        if (! $this->started_at || ! $this->finished_at) {
            return '-';
        }

        $seconds = $this->started_at->diffInSeconds($this->finished_at);
        $mins = intdiv($seconds, 60);
        $secs = $seconds % 60;

        return sprintf('%02d:%02d', $mins, $secs);
    }
}

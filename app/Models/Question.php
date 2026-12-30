<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
        'package_id',
        'category',
        'number',
        'sub_topic',
        'question_text',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'option_e',
        'correct_option',
        'score_a',
        'score_b',
        'score_c',
        'score_d',
        'score_e',
        'explanation',
    ];

    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'score_a' => 'integer',
            'score_b' => 'integer',
            'score_c' => 'integer',
            'score_d' => 'integer',
            'score_e' => 'integer',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function examAnswers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class);
    }

    public function effectiveCategory(): string
    {
        return $this->category ?: ($this->package?->category ?? 'TWK');
    }

    public function options(): array
    {
        return [
            'A' => $this->option_a,
            'B' => $this->option_b,
            'C' => $this->option_c,
            'D' => $this->option_d,
            'E' => $this->option_e,
        ];
    }

    public function scoreForOption(?string $option): int
    {
        if (! $option) {
            return 0;
        }

        return match (strtoupper($option)) {
            'A' => $this->score_a,
            'B' => $this->score_b,
            'C' => $this->score_c,
            'D' => $this->score_d,
            'E' => $this->score_e,
            default => 0,
        };
    }
}

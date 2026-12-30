<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = [
        'category',
        'number',
        'title',
        'description',
        'duration_minutes',
        'passing_grade',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'duration_minutes' => 'integer',
            'passing_grade' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('number');
    }

    public function examSessions(): HasMany
    {
        return $this->hasMany(ExamSession::class);
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'SKD' => 'Tryout SKD Lengkap (TWK + TIU + TKP)',
            'TWK' => 'Tes Wawasan Kebangsaan',
            'TIU' => 'Tes Intelegensia Umum',
            'TKP' => 'Tes Karakteristik Pribadi',
            default => $this->category,
        };
    }

    public function categoryColor(): string
    {
        return match ($this->category) {
            'SKD' => 'primary',
            'TWK' => 'azure',
            'TIU' => 'indigo',
            'TKP' => 'teal',
            default => 'secondary',
        };
    }

    public function maxScore(): int
    {
        return match ($this->category) {
            'SKD' => 550,
            default => 150,
        };
    }
}

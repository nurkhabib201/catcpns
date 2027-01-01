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

    /** Paket gabungan format SKD (SKD CPNS & Kedinasan): 110 soal TWK+TIU+TKP. */
    public function isCombinedSkd(): bool
    {
        return in_array($this->category, ['SKD', 'KEDINASAN'], true);
    }

    /** Jumlah soal yang dikerjakan peserta (paket gabungan diundi dari bank). */
    public function expectedQuestionCount(): int
    {
        return $this->isCombinedSkd() ? 110 : (int) ($this->questions_count ?? $this->questions()->count());
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'SKD' => 'Tryout SKD Lengkap (TWK + TIU + TKP)',
            'KEDINASAN' => 'Tryout Kedinasan (TWK + TIU + TKP)',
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
            'KEDINASAN' => 'purple',
            'TWK' => 'azure',
            'TIU' => 'indigo',
            'TKP' => 'teal',
            default => 'secondary',
        };
    }

    public function maxScore(): int
    {
        return $this->isCombinedSkd() ? 550 : 150;
    }
}

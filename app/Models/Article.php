<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = [
        'category_id', 'author_id', 'title', 'slug', 'excerpt', 'body',
        'cover_image', 'status', 'is_featured', 'views', 'published_at',
        'meta_title', 'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'views' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class, 'category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->status === 'published'
            && $this->published_at !== null
            && $this->published_at->lessThanOrEqualTo(now());
    }

    public static function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'artikel';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function coverUrl(): ?string
    {
        if (! $this->cover_image) {
            return null;
        }

        // Cover bawaan seeder ada di public/images, upload admin di storage.
        // Versi dari waktu ubah file agar browser tidak menampilkan
        // thumbnail lama dari cache saat file diganti dengan nama sama.
        $relative = str_starts_with($this->cover_image, 'images/')
            ? $this->cover_image
            : 'storage/'.$this->cover_image;
        $path = public_path($relative);
        $version = is_file($path) ? '?v='.filemtime($path) : '';

        return asset($relative).$version;
    }

    public function readingMinutes(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($this->body)) / 200));
    }

    /**
     * Render aman format sederhana: paragraf, ## subjudul, - daftar, **tebal**.
     * Semua HTML dari penulis di-escape terlebih dahulu.
     */
    public function renderedBody(): string
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($this->body)) ?: [];
        $html = '';
        $inList = false;
        $paragraph = [];

        $flushParagraph = function () use (&$html, &$paragraph) {
            if ($paragraph) {
                $html .= '<p>'.implode('<br>', array_map(fn ($l) => $this->inline($l), $paragraph)).'</p>';
                $paragraph = [];
            }
        };
        $closeList = function () use (&$html, &$inList) {
            if ($inList) {
                $html .= '</ul>';
                $inList = false;
            }
        };

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                $flushParagraph();
                $closeList();
                continue;
            }
            if (str_starts_with($line, '## ')) {
                $flushParagraph();
                $closeList();
                $html .= '<h2>'.$this->inline(substr($line, 3)).'</h2>';
                continue;
            }
            if (str_starts_with($line, '- ')) {
                $flushParagraph();
                if (! $inList) {
                    $html .= '<ul>';
                    $inList = true;
                }
                $html .= '<li>'.$this->inline(substr($line, 2)).'</li>';
                continue;
            }
            $closeList();
            $paragraph[] = $line;
        }
        $flushParagraph();
        $closeList();

        return $html;
    }

    private function inline(string $text): string
    {
        $escaped = e($text);

        return preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $escaped) ?? $escaped;
    }
}

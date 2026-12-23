<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'brouillon';

    public const STATUS_PENDING = 'en_attente';

    public const STATUS_PUBLISHED = 'publie';

    public const STATUS_ARCHIVED = 'archive';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'author_name',
        'category',
        'tags',
        'content',
        'status',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at');
    }

    public function getReadingTimeMinutesAttribute(): int
    {
        $plainText = trim(strip_tags((string) $this->content));
        if ($plainText === '') {
            return 1;
        }

        $words = preg_split('/\s+/u', $plainText, -1, PREG_SPLIT_NO_EMPTY);
        $wordCount = is_array($words) ? count($words) : 0;

        return max(1, (int) ceil($wordCount / 200));
    }

    public function getCategoryBadgeClassesAttribute(): string
    {
        return match ($this->category) {
            'Conseils Carrière' => 'bg-blue-100 text-blue-700',
            'Tutoriels Laravel' => 'bg-red-100 text-red-700',
            'Insertion Professionnelle' => 'bg-green-100 text-green-700',
            'Architecture & Bonnes Pratiques' => 'bg-purple-100 text-purple-700',
            default => 'bg-slate-100 text-slate-700',
        };
    }
}

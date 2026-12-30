<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ArticleService
{
    public function getPublishedArticlesPaginated(int $perPage = 6): LengthAwarePaginator
    {
        return Article::query()
            ->published()
            ->latest('published_at')
            ->paginate($perPage);
    }

    public function getPublishedArticleBySlug(string $slug): Article
    {
        return Article::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function calculateReadingTime(string $content): int
    {
        $wordCount = str_word_count(strip_tags($content));

        return max(1, (int) ceil($wordCount / 200));
    }
}

<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ArticleService
{
    public const DEFAULT_PER_PAGE = 6;

    /**
     * Retourne les articles publiés, triés du plus récent au plus ancien et paginés.
     *
     * @return LengthAwarePaginator<int, Article>
     */
    public function getPublishedArticlesPaginated(int $perPage = self::DEFAULT_PER_PAGE): LengthAwarePaginator
    {
        return Article::query()
            ->published()
            ->latest('published_at')
            ->paginate($perPage);
    }

    /**
     * Retourne un article publié par son slug ou déclenche une erreur 404.
     */
    public function getPublishedArticleBySlug(string $slug): Article
    {
        return Article::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();
    }
}

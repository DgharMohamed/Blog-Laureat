<?php

namespace Tests\Unit;

use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleServiceTest extends TestCase
{
    use RefreshDatabase;

    private ArticleService $articleService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->articleService = new ArticleService();
    }

    public function test_get_published_articles_paginated_returns_only_published_articles_sorted_latest_first(): void
    {
        $older = Article::factory()->published()->create([
            'title' => 'Article plus ancien',
            'published_at' => now()->subDays(5),
        ]);
        $newer = Article::factory()->published()->create([
            'title' => 'Article plus récent',
            'published_at' => now()->subDay(),
        ]);

        Article::factory()->draft()->create(['title' => 'Brouillon']);
        Article::factory()->pending()->create(['title' => 'En attente']);
        Article::factory()->archived()->create(['title' => 'Archivé']);
        Article::factory()->create([
            'title' => 'Publié sans date',
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => null,
        ]);

        $paginator = $this->articleService->getPublishedArticlesPaginated(6);

        $this->assertSame(2, $paginator->total());
        $this->assertSame($newer->id, $paginator->items()[0]->id);
        $this->assertSame($older->id, $paginator->items()[1]->id);
    }

    public function test_get_published_article_by_slug_returns_published_article(): void
    {
        $article = Article::factory()->published()->create([
            'slug' => 'article-publie-test',
        ]);

        $found = $this->articleService->getPublishedArticleBySlug('article-publie-test');

        $this->assertSame($article->id, $found->id);
    }

    public function test_get_published_article_by_slug_throws_for_non_published_articles(): void
    {
        foreach (['draft', 'pending', 'archived'] as $state) {
            $slug = 'article-' . $state;
            Article::factory()->{$state}()->create(['slug' => $slug]);

            try {
                $this->articleService->getPublishedArticleBySlug($slug);
                $this->fail("L'article au statut {$state} aurait dû lever ModelNotFoundException.");
            } catch (ModelNotFoundException) {
                $this->assertTrue(true);
            }
        }
    }

    public function test_get_published_article_by_slug_throws_for_unknown_slug(): void
    {
        $this->expectException(ModelNotFoundException::class);

        $this->articleService->getPublishedArticleBySlug('slug-inexistant');
    }

    public function test_calculate_reading_time_at_200_words_per_minute(): void
    {
        $shortContent = implode(' ', array_fill(0, 50, 'laravel'));
        $longContent = implode(' ', array_fill(0, 450, 'laravel'));

        $this->assertSame(1, $this->articleService->calculateReadingTime($shortContent));
        $this->assertSame(3, $this->articleService->calculateReadingTime($longContent));
    }
}

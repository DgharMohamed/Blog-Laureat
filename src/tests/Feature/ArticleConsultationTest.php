<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleConsultationTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_only_published_articles(): void
    {
        Article::factory()->published()->create([
            'title' => 'Conseils Laravel publiés',
        ]);
        Article::factory()->draft()->create([
            'title' => 'Brouillon confidentiel',
        ]);
        Article::factory()->pending()->create([
            'title' => 'Article en attente de modération',
        ]);
        Article::factory()->archived()->create([
            'title' => 'Ancien article archivé',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Conseils Laravel publiés')
            ->assertDontSee('Brouillon confidentiel')
            ->assertDontSee('Article en attente de modération')
            ->assertDontSee('Ancien article archivé');
    }

    public function test_home_page_displays_empty_state_when_no_articles_are_published(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Aucun article publié');
    }

    public function test_home_page_paginates_published_articles(): void
    {
        Article::factory()
            ->count(8)
            ->published()
            ->sequence(fn ($sequence) => [
                'title' => 'Article publié numéro ' . ($sequence->index + 1),
                'published_at' => now()->subDays($sequence->index),
            ])
            ->create();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Article publié numéro 1')
            ->assertSee('Article publié numéro 6')
            ->assertDontSee('Article publié numéro 7');

        $this->get(route('home', ['page' => 2]))
            ->assertOk()
            ->assertSee('Article publié numéro 7')
            ->assertSee('Article publié numéro 8')
            ->assertDontSee('Article publié numéro 1');
    }

    public function test_reader_can_view_complete_published_article(): void
    {
        $article = Article::factory()->published()->create([
            'title' => 'Réussir sa carrière avec Laravel',
            'slug' => 'reussir-carriere-laravel',
            'author_name' => 'Sara El Amrani',
            'category' => 'Conseils Carrière',
            'tags' => ['Laravel', 'Carrière'],
            'content' => 'Voici le contenu complet du retour d’expérience.',
            'published_at' => now(),
        ]);

        $this->get(route('articles.show', $article->slug))
            ->assertOk()
            ->assertSee('Réussir sa carrière avec Laravel')
            ->assertSee('Sara El Amrani')
            ->assertSee('Conseils Carrière')
            ->assertSee('#Laravel')
            ->assertSee('#Carrière')
            ->assertSee($article->published_at->format('d/m/Y'))
            ->assertSee('Voici le contenu complet du retour d’expérience.');
    }

    public function test_non_published_articles_return_custom_404_page(): void
    {
        foreach (['draft', 'pending', 'archived'] as $state) {
            $article = Article::factory()->{$state}()->create([
                'slug' => 'non-publie-' . $state,
            ]);

            $this->get(route('articles.show', $article->slug))
                ->assertNotFound()
                ->assertSee('Article introuvable');
        }
    }

    public function test_unknown_article_slug_returns_custom_404_page(): void
    {
        $this->get('/articles/article-totalement-inconnu')
            ->assertNotFound()
            ->assertSee('Article introuvable');
    }
}

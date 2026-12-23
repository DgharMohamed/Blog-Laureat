<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    protected $model = Article::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'slug' => fake()->unique()->slug(),
            'author_name' => fake()->name(),
            'category' => fake()->randomElement([
                'Conseils Carrière',
                'Tutoriels Laravel',
                'Insertion Professionnelle',
                'Architecture & Bonnes Pratiques',
            ]),
            'tags' => ['Laravel', 'Solicode'],
            'content' => fake()->paragraphs(4, true),
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function published(): static
    {
        return $this->state(fn (): array => [
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (): array => [
            'status' => Article::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (): array => [
            'status' => Article::STATUS_PENDING,
            'published_at' => null,
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (): array => [
            'status' => Article::STATUS_ARCHIVED,
            'published_at' => null,
        ]);
    }
}

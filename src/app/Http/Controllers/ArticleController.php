<?php

namespace App\Http\Controllers;

use App\Services\ArticleService;
use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    public function __construct(
        private readonly ArticleService $articleService
    ) {}

    public function show(string $slug): View
    {
        $article = $this->articleService->getPublishedArticleBySlug($slug);

        return view('articles.show', [
            'article' => $article,
        ]);
    }
}

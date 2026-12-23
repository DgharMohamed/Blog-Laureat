<?php

namespace App\Http\Controllers;

use App\Services\ArticleService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly ArticleService $articleService
    ) {}

    public function index(): View
    {
        $articles = $this->articleService->getPublishedArticlesPaginated();

        return view('home', [
            'articles' => $articles,
        ]);
    }
}

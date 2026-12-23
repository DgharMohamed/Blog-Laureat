@extends('layouts.app')

@section('title', 'Accueil — Blog des Lauréats')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                Communauté Solicode Tanger
            </span>
            <h1 class="mt-4 max-w-3xl text-4xl font-bold tracking-tight text-slate-900 md:text-5xl">
                Les conseils concrets des lauréats pour réussir votre parcours tech
            </h1>
            <p class="mt-4 max-w-2xl text-base leading-7 text-slate-500">
                Découvrez des retours d'expérience publiés par d'anciens apprenants sur Laravel, l'architecture logicielle, les entretiens techniques et l'insertion professionnelle.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="#articles" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    Découvrir les articles
                </a>
            </div>
        </div>
    </section>

    <section id="articles" class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Derniers articles publiés</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Seuls les articles validés et publiés sont accessibles publiquement.
                </p>
            </div>
            <p class="text-sm font-medium text-slate-500">
                {{ $articles->total() }} {{ $articles->total() > 1 ? 'articles' : 'article' }}
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($articles as $article)
                <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $article->category_badge_classes }}">
                            {{ $article->category }}
                        </span>
                        <span class="text-xs text-slate-500">
                            {{ $article->reading_time_minutes }} min
                        </span>
                    </div>

                    <h3 class="mt-4 text-lg font-semibold leading-snug text-slate-900">
                        <a href="{{ route('articles.show', $article->slug) }}" class="transition hover:text-indigo-600">
                            {{ $article->title }}
                        </a>
                    </h3>

                    <p class="mt-3 flex-1 text-sm leading-6 text-slate-500">
                        {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 140) }}
                    </p>

                    <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-sm">
                        <div>
                            <p class="font-medium text-slate-900">{{ $article->author_name }}</p>
                            @if ($article->published_at)
                                <p class="text-xs text-slate-500">
                                    {{ $article->published_at->format('d/m/Y') }}
                                </p>
                            @endif
                        </div>
                        <a href="{{ route('articles.show', $article->slug) }}" class="text-sm font-semibold text-indigo-600 transition hover:text-indigo-700">
                            Lire →
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <h3 class="text-lg font-semibold text-slate-900">Aucun article publié</h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Revenez bientôt pour découvrir les prochains retours d'expérience des lauréats.
                    </p>
                </div>
            @endforelse
        </div>

        @if ($articles->hasPages())
            <div class="mt-10 border-t border-slate-200 pt-6">
                {{ $articles->links() }}
            </div>
        @endif
    </section>
@endsection

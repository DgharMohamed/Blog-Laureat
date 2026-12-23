@extends('layouts.app')

@section('title', $article->title . ' — Blog des Lauréats')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 transition hover:text-indigo-700">
            ← Retour aux articles
        </a>

        <article class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
            <div class="flex flex-wrap items-center gap-3">
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $article->category_badge_classes }}">
                    {{ $article->category }}
                </span>
                <span class="text-xs font-medium text-slate-500">
                    {{ $article->reading_time_minutes }} min de lecture
                </span>
            </div>

            <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                {{ $article->title }}
            </h1>

            <div class="mt-5 flex flex-wrap items-center gap-x-3 gap-y-1 border-b border-slate-200 pb-6 text-sm text-slate-500">
                <span class="font-medium text-slate-900">Par {{ $article->author_name }}</span>
                @if ($article->published_at)
                    <span aria-hidden="true">·</span>
                    <time datetime="{{ $article->published_at->toDateString() }}">
                        Publié le {{ $article->published_at->format('d/m/Y') }}
                    </time>
                @endif
            </div>

            @if (! empty($article->tags))
                <ul class="mt-6 flex flex-wrap gap-2" aria-label="Tags de l'article">
                    @foreach ($article->tags as $tag)
                        <li class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                            #{{ $tag }}
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-8 whitespace-pre-line text-base leading-8 text-slate-700">{{ $article->content }}</div>

            <div class="mt-10 border-t border-slate-200 pt-6">
                <a href="{{ route('home') }}" class="inline-flex items-center rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    ← Voir tous les articles
                </a>
            </div>
        </article>
    </div>
@endsection

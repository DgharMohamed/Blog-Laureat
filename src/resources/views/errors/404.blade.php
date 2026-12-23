@extends('layouts.app')

@section('title', 'Page introuvable (404) — Blog des Lauréats')

@section('content')
    <section class="mx-auto flex max-w-2xl flex-col items-center px-4 py-20 text-center sm:px-6 lg:px-8">
        <span class="inline-flex items-center rounded-full bg-indigo-50 px-4 py-1.5 text-sm font-semibold text-indigo-700">
            Erreur 404
        </span>
        <h1 class="mt-6 text-4xl font-bold tracking-tight text-slate-900">
            Article introuvable
        </h1>
        <p class="mt-4 max-w-lg text-base leading-7 text-slate-500">
            La page demandée n'existe pas ou cet article n'est pas encore publié. Vous pouvez retourner sur la page d'accueil pour parcourir les articles disponibles.
        </p>
        <div class="mt-8">
            <a href="{{ route('home') }}" class="inline-flex items-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                ← Retour à l'accueil
            </a>
        </div>
    </section>
@endsection

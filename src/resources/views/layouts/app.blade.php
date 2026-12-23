<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Blog des Lauréats — Solicode Tanger')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-900 antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-bold text-slate-900 transition hover:text-indigo-600">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-sm font-bold text-white shadow-sm">
                    BL
                </span>
                <span class="text-lg tracking-tight">Blog des Lauréats</span>
            </a>

            <nav class="hidden items-center gap-6 md:flex" aria-label="Navigation principale">
                <a href="{{ route('home') }}" class="text-sm font-medium {{ request()->routeIs('home') ? 'text-indigo-600' : 'text-slate-600 hover:text-slate-900' }} transition">
                    Accueil
                </a>
                <a href="{{ route('home') }}#articles" class="text-sm font-medium text-slate-600 transition hover:text-slate-900">
                    Articles
                </a>
                <span class="cursor-not-allowed rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white opacity-90" title="Disponible dans un prochain sprint">
                    Espace Lauréat
                </span>
            </nav>

            <button
                id="mobile-menu-toggle"
                type="button"
                aria-controls="mobile-menu"
                aria-expanded="false"
                aria-label="Ouvrir le menu"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 p-2 text-slate-700 transition hover:bg-slate-50 md:hidden"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </div>

        <nav id="mobile-menu" class="hidden border-t border-slate-200 bg-white px-4 py-4 md:hidden" aria-label="Navigation mobile">
            <div class="flex flex-col gap-3">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    Accueil
                </a>
                <a href="{{ route('home') }}#articles" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Articles
                </a>
                <span class="inline-flex justify-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white opacity-90">
                    Espace Lauréat
                </span>
            </div>
        </nav>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-16 bg-indigo-950 py-12 text-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <div>
                <p class="text-lg font-semibold">Blog des Lauréats</p>
                <p class="mt-1 text-sm text-indigo-200">
                    Retours d'expérience et conseils professionnels de la communauté Solicode Tanger.
                </p>
            </div>
            <div class="flex flex-col gap-2 text-sm text-indigo-200 sm:items-end">
                <a href="{{ route('home') }}" class="transition hover:text-white">Accueil</a>
                <p class="text-xs text-indigo-300">Promotion 2026/2027 — Solicode Tanger</p>
            </div>
        </div>
    </footer>
</body>
</html>

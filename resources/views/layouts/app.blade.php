<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Enciclopedia y bestiario de criaturas, demonios, ángeles y entidades sobrenaturales de la serie Supernatural.')">

    <title>
        @hasSection('title')
            @yield('title') — {{ config('app.name', 'SupernaturaList') }}
        @else
            {{ config('app.name', 'SupernaturaList') }} — Bestiario de Supernatural
        @endif
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100 antialiased flex flex-col selection:bg-amber-500/30 selection:text-amber-200">
    <header class="sticky top-0 z-30 border-b border-zinc-800/80 bg-zinc-950/90 backdrop-blur">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-500/15 text-amber-400 ring-1 ring-amber-500/30 group-hover:bg-amber-500/25 transition">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 3l2.6 15.6L5.5 9.2h13l-9.1 9.4L12 3z" />
                            </svg>
                        </span>
                        <span class="text-lg font-bold tracking-tight text-zinc-100">
                            Supernatura<span class="text-amber-400">List</span>
                        </span>
                    </a>

                    <nav class="hidden md:flex items-center gap-1 text-sm">
                        <a href="{{ route('home') }}"
                           class="rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('home', 'character.show', 'category.show', 'season.show') ? 'bg-zinc-800 text-amber-300' : 'text-zinc-300 hover:bg-zinc-900 hover:text-white' }}">
                            Bestiario
                        </a>
                        @auth
                            <a href="{{ route('admin.characters.index') }}"
                               class="rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.characters.*') ? 'bg-zinc-800 text-amber-300' : 'text-zinc-300 hover:bg-zinc-900 hover:text-white' }}">
                                Mis Criaturas
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.categories.index') }}"
                                   class="rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-zinc-800 text-amber-300' : 'text-zinc-300 hover:bg-zinc-900 hover:text-white' }}">
                                    Categorías
                                </a>
                                <a href="{{ route('admin.seasons.index') }}"
                                   class="rounded-lg px-3 py-2 font-medium transition {{ request()->routeIs('admin.seasons.*') ? 'bg-zinc-800 text-amber-300' : 'text-zinc-300 hover:bg-zinc-900 hover:text-white' }}">
                                    Temporadas
                                </a>
                            @endif
                        @endauth
                    </nav>
                </div>

                <div class="hidden md:flex items-center gap-3 text-sm">
                    @guest
                        <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 font-medium text-zinc-300 hover:text-white transition">
                            Iniciar sesión
                        </a>
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-lg bg-amber-500 px-3.5 py-2 font-semibold text-zinc-950 hover:bg-amber-400 transition">
                                Registrarse
                            </a>
                        @endif
                    @else
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center gap-2 rounded-full bg-zinc-900 px-3 py-1 text-xs text-zinc-300 ring-1 ring-zinc-800">
                                <span class="h-2 w-2 rounded-full {{ auth()->user()->isAdmin() ? 'bg-amber-400' : 'bg-emerald-400' }}"></span>
                                {{ auth()->user()->name }}
                                <span class="text-zinc-500">· {{ auth()->user()->role->label() }}</span>
                            </span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="rounded-lg border border-zinc-800 px-3 py-1.5 text-xs font-medium text-zinc-300 hover:border-zinc-700 hover:bg-zinc-900 hover:text-white transition cursor-pointer">
                                    Salir
                                </button>
                            </form>
                        </div>
                    @endguest
                </div>

                <button type="button" data-mobile-menu-toggle class="md:hidden rounded-lg p-2 text-zinc-400 hover:bg-zinc-900 hover:text-white" aria-label="Abrir menú">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div data-mobile-menu class="hidden md:hidden border-t border-zinc-800 bg-zinc-950 px-4 py-4 space-y-2 text-sm">
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-zinc-200 hover:bg-zinc-900">Bestiario</a>
            @auth
                <a href="{{ route('admin.characters.index') }}" class="block rounded-lg px-3 py-2 text-zinc-200 hover:bg-zinc-900">Mis Criaturas</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.categories.index') }}" class="block rounded-lg px-3 py-2 text-zinc-200 hover:bg-zinc-900">Categorías</a>
                    <a href="{{ route('admin.seasons.index') }}" class="block rounded-lg px-3 py-2 text-zinc-200 hover:bg-zinc-900">Temporadas</a>
                @endif
                <div class="pt-2 border-t border-zinc-800 flex items-center justify-between">
                    <span class="text-xs text-zinc-400">{{ auth()->user()->name }} ({{ auth()->user()->role->label() }})</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-zinc-700 px-3 py-1.5 text-xs text-zinc-200">Salir</button>
                    </form>
                </div>
            @else
                <div class="pt-2 border-t border-zinc-800 flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center rounded-lg border border-zinc-800 px-3 py-2 text-zinc-200">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center rounded-lg bg-amber-500 px-3 py-2 font-semibold text-zinc-950">Registrarse</a>
                </div>
            @endguest
        </div>
    </header>

    <main class="flex-1">
        @if(session('info') || session('status'))
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6">
                <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                    {{ session('info') ?? session('status') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6">
                <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                    <p class="font-semibold mb-1">Por favor corrige los siguientes errores:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-16 border-t border-zinc-800/80 bg-zinc-950 py-8 text-center text-xs text-zinc-500">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
            <p>SupernaturaList — Diario del Cazador &amp; Enciclopedia de Criaturas</p>
            <p>Actualizado a Laravel 13 · Blade · Tailwind CSS v4</p>
        </div>
    </footer>
</body>
</html>

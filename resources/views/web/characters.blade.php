@extends('layouts.app')

@section('title')
    @if($activeCategory)
        Categoría: {{ $activeCategory->name }}
    @elseif($activeSeason)
        {{ $activeSeason->name }}
    @else
        Bestiario de Criaturas
    @endif
@endsection

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
    {{-- Hero & Search --}}
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-950 to-zinc-900 p-6 sm:p-10 mb-8">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-500/10 px-3 py-1 text-xs font-medium text-amber-300 ring-1 ring-amber-500/30 mb-4">
                Diario de Cacería · Enciclopedia Sobrenatural
            </span>
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
                @if($activeCategory)
                    {{ $activeCategory->name }}
                @elseif($activeSeason)
                    Criaturas de {{ $activeSeason->name }}
                @else
                    Bestiario de <span class="text-amber-400">Supernatural</span>
                @endif
            </h1>
            <p class="mt-3 text-sm sm:text-base text-zinc-400">
                @if($activeCategory && $activeCategory->body)
                    {{ $activeCategory->body }}
                @else
                    Explora fichas detalladas de demonios, ángeles, monstruos, fantasmas y entidades primordiales: historia, habilidades y debilidades confirmadas.
                @endif
            </p>
        </div>

        <form method="GET" action="{{ route('home') }}" class="mt-6 grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-5">
                <input
                    type="search"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Buscar criatura, habilidad o debilidad..."
                    class="w-full rounded-xl border border-zinc-700 bg-zinc-950/90 px-4 py-2.5 text-sm text-zinc-100 placeholder-zinc-500 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500"
                >
            </div>
            <div class="sm:col-span-3">
                <select name="category" class="w-full rounded-xl border border-zinc-700 bg-zinc-950/90 px-3 py-2.5 text-sm text-zinc-200 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected(($filters['category'] ?? '') === $cat->slug)>
                            {{ $cat->name }} ({{ $cat->published_characters_count }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <select name="danger" class="w-full rounded-xl border border-zinc-700 bg-zinc-950/90 px-3 py-2.5 text-sm text-zinc-200 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                    <option value="">Peligro: Todos</option>
                    @foreach(['Bajo', 'Medio', 'Alto', 'Apocalíptico'] as $level)
                        <option value="{{ $level }}" @selected(($filters['danger'] ?? '') === $level)>{{ $level }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="w-full rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-semibold text-zinc-950 hover:bg-amber-400 transition cursor-pointer">
                    Filtrar
                </button>
                @if(array_filter($filters))
                    <a href="{{ route('home') }}" title="Limpiar filtros" class="inline-flex items-center justify-center rounded-xl border border-zinc-700 px-3 text-zinc-300 hover:bg-zinc-800 transition">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Sidebar filters --}}
        <aside class="lg:col-span-3 space-y-6">
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-5">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-3">Categorías</h2>
                <ul class="space-y-1 text-sm">
                    <li>
                        <a href="{{ route('home') }}"
                           class="flex items-center justify-between rounded-lg px-3 py-2 transition {{ !$activeCategory && empty($filters['category']) ? 'bg-amber-500/15 text-amber-300 font-medium' : 'text-zinc-300 hover:bg-zinc-800' }}">
                            <span>Todas</span>
                        </a>
                    </li>
                    @foreach($categories as $category)
                        <li>
                            <a href="{{ route('category.show', $category) }}"
                               class="flex items-center justify-between rounded-lg px-3 py-2 transition {{ ($activeCategory?->id === $category->id || ($filters['category'] ?? '') === $category->slug) ? 'bg-amber-500/15 text-amber-300 font-medium' : 'text-zinc-300 hover:bg-zinc-800' }}">
                                <span>{{ $category->name }}</span>
                                <span class="rounded-full bg-zinc-800 px-2 py-0.5 text-xs text-zinc-400">{{ $category->published_characters_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 p-5">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-3">Temporadas</h2>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($seasons as $season)
                        <a href="{{ route('season.show', $season) }}"
                           class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-medium transition {{ ($activeSeason?->id === $season->id || ($filters['season'] ?? '') === $season->slug) ? 'bg-amber-500 text-zinc-950' : 'bg-zinc-800/80 text-zinc-300 hover:bg-zinc-700' }}">
                            <span>{{ $season->number ? 'T'.$season->number : $season->name }}</span>
                            <span class="opacity-70">({{ $season->published_characters_count }})</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>

        {{-- Character Grid --}}
        <div class="lg:col-span-9">
            @if($characters->isEmpty())
                <div class="rounded-2xl border border-dashed border-zinc-800 bg-zinc-900/40 p-12 text-center">
                    <p class="text-lg font-medium text-zinc-200">No se encontraron criaturas con esos criterios</p>
                    <p class="mt-1 text-sm text-zinc-500">Prueba ajustando tu búsqueda o explora todas las categorías del bestiario.</p>
                    <a href="{{ route('home') }}" class="mt-4 inline-block rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-amber-400 transition">
                        Ver todo el bestiario
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($characters as $character)
                        <article class="group flex flex-col overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/70 hover:border-amber-500/40 transition">
                            <a href="{{ route('character.show', $character) }}" class="relative block aspect-[16/10] overflow-hidden bg-zinc-950">
                                @if($character->image_url)
                                    <img src="{{ $character->image_url }}" alt="{{ $character->name }}" loading="lazy" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-zinc-900 via-zinc-950 to-amber-950/20 text-zinc-600">
                                        <svg class="h-12 w-12 text-amber-500/30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M12 3l2.6 15.6L5.5 9.2h13l-9.1 9.4L12 3z" />
                                        </svg>
                                        <span class="mt-2 text-[11px] uppercase tracking-widest text-zinc-500">{{ $character->category->name }}</span>
                                    </div>
                                @endif
                                @if($character->danger_level)
                                    @php
                                        $dangerColor = match ($character->danger_level) {
                                            'Apocalíptico' => 'bg-rose-500/90 text-white',
                                            'Alto' => 'bg-orange-500/90 text-zinc-950',
                                            'Medio' => 'bg-amber-400/90 text-zinc-950',
                                            default => 'bg-zinc-800/90 text-zinc-200',
                                        };
                                    @endphp
                                    <span class="absolute top-3 right-3 rounded-full px-2.5 py-0.5 text-[11px] font-semibold shadow {{ $dangerColor }}">
                                        {{ $character->danger_level }}
                                    </span>
                                @endif
                            </a>

                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex items-center gap-2 text-xs text-amber-400 font-medium mb-2">
                                    <a href="{{ route('category.show', $character->category) }}" class="hover:underline">
                                        {{ $character->category->name }}
                                    </a>
                                </div>

                                <h3 class="text-lg font-bold text-white group-hover:text-amber-300 transition">
                                    <a href="{{ route('character.show', $character) }}">{{ $character->name }}</a>
                                </h3>

                                @if($character->excerpt)
                                    <p class="mt-2 text-sm text-zinc-400 line-clamp-3 flex-1">{{ $character->excerpt }}</p>
                                @endif

                                @if($character->seasons->isNotEmpty())
                                    <div class="mt-4 flex flex-wrap gap-1">
                                        @foreach($character->seasons->take(4) as $season)
                                            <span class="rounded bg-zinc-800 px-2 py-0.5 text-[11px] text-zinc-400">
                                                {{ $season->number ? 'T'.$season->number : $season->name }}
                                            </span>
                                        @endforeach
                                        @if($character->seasons->count() > 4)
                                            <span class="rounded bg-zinc-800 px-2 py-0.5 text-[11px] text-zinc-500">
                                                +{{ $character->seasons->count() - 4 }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <div class="mt-4 pt-4 border-t border-zinc-800/80">
                                    <a href="{{ route('character.show', $character) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-amber-400 hover:text-amber-300">
                                        Leer ficha completa <span aria-hidden="true">→</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $characters->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

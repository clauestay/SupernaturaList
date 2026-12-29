@extends('layouts.app')

@section('title', $character->name)
@section('meta_description', $character->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($character->rendered_body), 155))

@section('content')
<div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-10">
    {{-- Breadcrumbs --}}
    <nav class="flex items-center gap-2 text-xs text-zinc-400 mb-6" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-amber-300 transition">Bestiario</a>
        <span>/</span>
        <a href="{{ route('category.show', $character->category) }}" class="hover:text-amber-300 transition">{{ $character->category->name }}</a>
        <span>/</span>
        <span class="text-zinc-200 truncate">{{ $character->name }}</span>
    </nav>

    <article class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/70">
        @if($character->image_url)
            <div class="aspect-[16/8] w-full overflow-hidden bg-zinc-950 border-b border-zinc-800">
                <img src="{{ $character->image_url }}" alt="{{ $character->name }}" class="h-full w-full object-cover">
            </div>
        @endif

        <div class="p-6 sm:p-10">
            <div class="flex flex-wrap items-center gap-2 mb-4">
                <a href="{{ route('category.show', $character->category) }}"
                   class="inline-flex items-center rounded-full bg-amber-500/15 px-3 py-1 text-xs font-semibold text-amber-300 ring-1 ring-amber-500/30 hover:bg-amber-500/25 transition">
                    {{ $character->category->name }}
                </a>
                @if($character->danger_level)
                    <span class="inline-flex items-center rounded-full bg-rose-500/15 px-3 py-1 text-xs font-semibold text-rose-300 ring-1 ring-rose-500/30">
                        Nivel de peligro: {{ $character->danger_level }}
                    </span>
                @endif
            </div>

            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">{{ $character->name }}</h1>

            @if($character->excerpt)
                <p class="mt-4 text-base sm:text-lg text-zinc-300 leading-relaxed border-l-2 border-amber-500/60 pl-4">
                    {{ $character->excerpt }}
                </p>
            @endif

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-y border-zinc-800 py-4 text-xs text-zinc-400">
                <span>Documentado por <strong class="text-zinc-200">{{ $character->user->name }}</strong></span>
                <span>Actualizado {{ $character->updated_at->diffForHumans() }}</span>
            </div>

            <div class="prose prose-invert prose-amber max-w-none mt-8 prose-headings:tracking-tight prose-a:text-amber-400">
                {!! $character->rendered_body !!}
            </div>

            @if($character->seasons->isNotEmpty())
                <div class="mt-10 pt-6 border-t border-zinc-800">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-3">Apariciones por temporada</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach($character->seasons as $season)
                            <a href="{{ route('season.show', $season) }}"
                               class="rounded-lg border border-zinc-700 bg-zinc-800/70 px-3 py-1.5 text-xs font-medium text-zinc-200 hover:border-amber-500/50 hover:text-amber-300 transition">
                                {{ $season->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </article>

    @if($related->isNotEmpty())
        <section class="mt-12">
            <h2 class="text-lg font-bold text-white mb-4">Otras criaturas en {{ $character->category->name }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach($related as $item)
                    <a href="{{ route('character.show', $item) }}" class="rounded-xl border border-zinc-800 bg-zinc-900/60 p-4 hover:border-amber-500/40 transition">
                        <h3 class="font-semibold text-zinc-100">{{ $item->name }}</h3>
                        @if($item->excerpt)
                            <p class="mt-1 text-xs text-zinc-400 line-clamp-2">{{ $item->excerpt }}</p>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

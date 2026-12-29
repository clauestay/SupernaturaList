@extends('layouts.app')

@section('title', 'Detalle: ' . $character->name)

@section('content')
<div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.characters.index') }}" class="text-xs text-zinc-400 hover:text-amber-300">← Volver al listado</a>
            <h1 class="mt-2 text-2xl font-bold text-white">{{ $character->name }}</h1>
        </div>
        <a href="{{ route('admin.characters.edit', $character) }}" class="rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-amber-400 transition">
            Editar
        </a>
    </div>

    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 sm:p-8 space-y-6">
        @if($character->image_url)
            <img src="{{ $character->image_url }}" alt="{{ $character->name }}" class="max-h-80 w-full rounded-xl object-cover border border-zinc-800">
        @endif

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-zinc-500">Slug</dt>
                <dd class="font-mono text-zinc-200">{{ $character->slug }}</dd>
            </div>
            <div>
                <dt class="text-zinc-500">Categoría</dt>
                <dd class="text-zinc-200">{{ $character->category->name }}</dd>
            </div>
            <div>
                <dt class="text-zinc-500">Estado</dt>
                <dd class="mt-1">
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $character->status->badgeClasses() }}">
                        {{ $character->status->label() }}
                    </span>
                </dd>
            </div>
            <div>
                <dt class="text-zinc-500">Nivel de peligro</dt>
                <dd class="text-zinc-200">{{ $character->danger_level ?: 'Sin especificar' }}</dd>
            </div>
            <div>
                <dt class="text-zinc-500">Autor</dt>
                <dd class="text-zinc-200">{{ $character->user->name }}</dd>
            </div>
            <div>
                <dt class="text-zinc-500">Temporadas</dt>
                <dd class="mt-1 flex flex-wrap gap-1.5">
                    @foreach($character->seasons as $season)
                        <span class="rounded bg-zinc-800 px-2 py-0.5 text-xs text-zinc-300">{{ $season->name }}</span>
                    @endforeach
                </dd>
            </div>
        </dl>

        @if($character->excerpt)
            <div class="border-t border-zinc-800 pt-4">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-2">Extracto</h2>
                <p class="text-sm text-zinc-300">{{ $character->excerpt }}</p>
            </div>
        @endif

        <div class="border-t border-zinc-800 pt-4">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-3">Descripción renderizada</h2>
            <div class="prose prose-invert prose-amber max-w-none">
                {!! $character->rendered_body !!}
            </div>
        </div>
    </div>
</div>
@endsection

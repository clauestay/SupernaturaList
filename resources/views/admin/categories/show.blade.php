@extends('layouts.app')

@section('title', 'Categoría: ' . $category->name)

@section('content')
<div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <a href="{{ route('admin.categories.index') }}" class="text-xs text-zinc-400 hover:text-amber-300">← Volver a categorías</a>
            <h1 class="mt-2 text-2xl font-bold text-white">{{ $category->name }}</h1>
        </div>
        <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-amber-400">
            Editar
        </a>
    </div>

    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 space-y-4 text-sm">
        <div>
            <span class="text-zinc-500">Slug:</span>
            <span class="font-mono text-zinc-200 ml-1">{{ $category->slug }}</span>
        </div>
        <div>
            <span class="text-zinc-500">Criaturas registradas:</span>
            <span class="text-zinc-200 ml-1">{{ $category->characters_count }}</span>
        </div>
        <div>
            <span class="block text-zinc-500 mb-1">Descripción:</span>
            <p class="text-zinc-300">{{ $category->body ?: 'Sin descripción.' }}</p>
        </div>
    </div>
</div>
@endsection

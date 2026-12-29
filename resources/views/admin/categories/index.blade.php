@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
<div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Categorías</h1>
            <p class="mt-1 text-sm text-zinc-400">Clasificación principal del bestiario sobrenatural.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}"
           class="rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-semibold text-zinc-950 hover:bg-amber-400 transition">
            + Nueva categoría
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/70">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-800 text-sm">
                <thead class="bg-zinc-900/90 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">
                    <tr>
                        <th class="px-5 py-3.5">Nombre</th>
                        <th class="px-5 py-3.5">Slug</th>
                        <th class="px-5 py-3.5">Criaturas</th>
                        <th class="px-5 py-3.5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/80">
                    @forelse($categories as $category)
                        <tr class="hover:bg-zinc-800/40 transition">
                            <td class="px-5 py-4 font-medium text-white">{{ $category->name }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-zinc-400">{{ $category->slug }}</td>
                            <td class="px-5 py-4 text-zinc-300">{{ $category->characters_count }}</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.categories.show', $category) }}" class="inline-flex rounded-lg border border-zinc-700 px-2.5 py-1 text-xs font-medium text-zinc-300 hover:bg-zinc-800">Ver</a>
                                <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex rounded-lg border border-amber-500/40 px-2.5 py-1 text-xs font-medium text-amber-300 hover:bg-amber-500/10">Editar</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline" data-confirm="¿Eliminar la categoría {{ $category->name }} y sus criaturas asociadas?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex rounded-lg border border-rose-500/40 px-2.5 py-1 text-xs font-medium text-rose-300 hover:bg-rose-500/15 cursor-pointer">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-zinc-500">No hay categorías registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $categories->links() }}</div>
</div>
@endsection

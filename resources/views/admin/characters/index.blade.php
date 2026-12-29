@extends('layouts.app')

@section('title', 'Gestión de Criaturas')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">
                {{ auth()->user()->isAdmin() ? 'Todas las Criaturas' : 'Mis Criaturas' }}
            </h1>
            <p class="mt-1 text-sm text-zinc-400">Administra fichas del bestiario, borradores e imágenes.</p>
        </div>
        <a href="{{ route('admin.characters.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-semibold text-zinc-950 hover:bg-amber-400 transition">
            + Nueva criatura
        </a>
    </div>

    <form method="GET" action="{{ route('admin.characters.index') }}" class="mb-6 flex flex-col sm:flex-row gap-3">
        <input type="search" name="search" value="{{ $search }}" placeholder="Buscar por nombre o slug..."
               class="flex-1 rounded-xl border border-zinc-800 bg-zinc-900 px-4 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-amber-500 focus:outline-none">
        <select name="status" class="rounded-xl border border-zinc-800 bg-zinc-900 px-3 py-2 text-sm text-zinc-200 focus:border-amber-500 focus:outline-none">
            <option value="">Todos los estados</option>
            @foreach(\App\Enums\CharacterStatus::cases() as $case)
                <option value="{{ $case->value }}" @selected($status === $case->value)>{{ $case->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl border border-zinc-700 bg-zinc-800 px-4 py-2 text-sm font-medium text-zinc-100 hover:bg-zinc-700 transition cursor-pointer">
            Filtrar
        </button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/70">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-800 text-sm">
                <thead class="bg-zinc-900/90 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">
                    <tr>
                        <th class="px-5 py-3.5">Nombre</th>
                        <th class="px-5 py-3.5">Categoría</th>
                        @if(auth()->user()->isAdmin())
                            <th class="px-5 py-3.5">Autor</th>
                        @endif
                        <th class="px-5 py-3.5">Estado</th>
                        <th class="px-5 py-3.5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/80">
                    @forelse($characters as $character)
                        <tr class="hover:bg-zinc-800/40 transition">
                            <td class="px-5 py-4">
                                <div class="font-medium text-white">{{ $character->name }}</div>
                                <div class="text-xs text-zinc-500">/{{ $character->slug }}</div>
                            </td>
                            <td class="px-5 py-4 text-zinc-300">{{ $character->category->name }}</td>
                            @if(auth()->user()->isAdmin())
                                <td class="px-5 py-4 text-zinc-400">{{ $character->user->name }}</td>
                            @endif
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $character->status->badgeClasses() }}">
                                    {{ $character->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.characters.show', $character) }}" class="inline-flex rounded-lg border border-zinc-700 px-2.5 py-1 text-xs font-medium text-zinc-300 hover:bg-zinc-800">
                                    Ver
                                </a>
                                <a href="{{ route('admin.characters.edit', $character) }}" class="inline-flex rounded-lg border border-amber-500/40 px-2.5 py-1 text-xs font-medium text-amber-300 hover:bg-amber-500/10">
                                    Editar
                                </a>
                                <form method="POST" action="{{ route('admin.characters.destroy', $character) }}" class="inline" data-confirm="¿Seguro que deseas eliminar a {{ $character->name }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex rounded-lg border border-rose-500/40 px-2.5 py-1 text-xs font-medium text-rose-300 hover:bg-rose-500/15 cursor-pointer">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() ? 5 : 4 }}" class="px-5 py-10 text-center text-zinc-500">
                                Todavía no hay criaturas registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $characters->links() }}
    </div>
</div>
@endsection

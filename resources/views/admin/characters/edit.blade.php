@extends('layouts.app')

@section('title', 'Editar: ' . $character->name)

@section('content')
<div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.characters.index') }}" class="text-xs text-zinc-400 hover:text-amber-300">← Volver al listado</a>
            <h1 class="mt-2 text-2xl font-bold text-white">Editar criatura</h1>
        </div>
        @if($character->isPublished())
            <a href="{{ route('character.show', $character) }}" class="rounded-xl border border-zinc-700 px-3.5 py-2 text-xs font-medium text-zinc-300 hover:bg-zinc-800">
                Ver ficha pública ↗
            </a>
        @endif
    </div>

    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.characters.update', $character) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.characters.partials.form', ['character' => $character])
        </form>
    </div>
</div>
@endsection

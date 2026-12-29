@extends('layouts.app')

@section('title', 'Editar Temporada: ' . $season->name)

@section('content')
<div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6">
        <a href="{{ route('admin.seasons.index') }}" class="text-xs text-zinc-400 hover:text-amber-300">← Volver a temporadas</a>
        <h1 class="mt-2 text-2xl font-bold text-white">Editar temporada</h1>
    </div>

    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.seasons.update', $season) }}">
            @csrf
            @method('PUT')
            @include('admin.seasons.partials.form', ['season' => $season])
        </form>
    </div>
</div>
@endsection

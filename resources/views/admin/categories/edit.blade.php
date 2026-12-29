@extends('layouts.app')

@section('title', 'Editar Categoría: ' . $category->name)

@section('content')
<div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6">
        <a href="{{ route('admin.categories.index') }}" class="text-xs text-zinc-400 hover:text-amber-300">← Volver a categorías</a>
        <h1 class="mt-2 text-2xl font-bold text-white">Editar categoría</h1>
    </div>

    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            @include('admin.categories.partials.form', ['category' => $category])
        </form>
    </div>
</div>
@endsection

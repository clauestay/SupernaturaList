@extends('layouts.app')

@section('title', 'Nueva Criatura')

@section('content')
<div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6">
        <a href="{{ route('admin.characters.index') }}" class="text-xs text-zinc-400 hover:text-amber-300">← Volver al listado</a>
        <h1 class="mt-2 text-2xl font-bold text-white">Crear nueva criatura</h1>
    </div>

    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.characters.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.characters.partials.form')
        </form>
    </div>
</div>
@endsection

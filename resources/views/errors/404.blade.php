@extends('layouts.app')

@section('title', '404 — No encontrado')

@section('content')
<div class="mx-auto max-w-lg px-4 py-20 text-center">
    <p class="text-5xl font-bold text-amber-400">404</p>
    <h1 class="mt-3 text-2xl font-bold text-white">Criatura o página no encontrada</h1>
    <p class="mt-2 text-sm text-zinc-400">El registro que buscas no existe o todavía se encuentra en borrador.</p>
    <a href="{{ route('home') }}" class="mt-6 inline-block rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-zinc-950 hover:bg-amber-400 transition">
        Volver al bestiario
    </a>
</div>
@endsection

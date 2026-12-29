@extends('layouts.app')

@section('title', 'Recuperar contraseña')

@section('content')
<div class="mx-auto max-w-md px-4 py-14">
    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 sm:p-8 shadow-xl">
        <h1 class="text-2xl font-bold text-white">Recuperar contraseña</h1>
        <p class="mt-1 text-sm text-zinc-400">Ingresa tu correo electrónico y te enviaremos un enlace de restablecimiento.</p>

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-zinc-300 mb-1">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
            </div>

            <button type="submit" class="w-full rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-semibold text-zinc-950 hover:bg-amber-400 transition cursor-pointer">
                Enviar enlace de recuperación
            </button>
        </form>
    </div>
</div>
@endsection

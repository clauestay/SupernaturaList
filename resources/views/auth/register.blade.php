@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
<div class="mx-auto max-w-md px-4 py-14">
    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 sm:p-8 shadow-xl">
        <h1 class="text-2xl font-bold text-white">Crear cuenta</h1>
        <p class="mt-1 text-sm text-zinc-400">Únete como colaborador y documenta nuevas criaturas.</p>

        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-zinc-300 mb-1">Nombre</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-zinc-300 mb-1">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-zinc-300 mb-1">Contraseña</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-zinc-300 mb-1">Confirmar contraseña</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
            </div>

            <button type="submit" class="w-full rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-semibold text-zinc-950 hover:bg-amber-400 transition cursor-pointer">
                Registrarse
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-zinc-400">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="font-medium text-amber-400 hover:text-amber-300">Inicia sesión</a>
        </p>
    </div>
</div>
@endsection

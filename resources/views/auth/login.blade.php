@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<div class="mx-auto max-w-md px-4 py-14">
    <div class="rounded-2xl border border-zinc-800 bg-zinc-900/70 p-6 sm:p-8 shadow-xl">
        <h1 class="text-2xl font-bold text-white">Iniciar sesión</h1>
        <p class="mt-1 text-sm text-zinc-400">Accede al panel de cazadores para gestionar el bestiario.</p>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-zinc-300 mb-1">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block text-sm font-medium text-zinc-300">Contraseña</label>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-amber-400 hover:text-amber-300">
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif
                </div>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
            </div>

            <label class="flex items-center gap-2 text-sm text-zinc-400">
                <input type="checkbox" name="remember" class="rounded border-zinc-700 bg-zinc-950 text-amber-500 focus:ring-amber-500">
                Recordar sesión
            </label>

            <button type="submit" class="w-full rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-semibold text-zinc-950 hover:bg-amber-400 transition cursor-pointer">
                Entrar
            </button>
        </form>

        @if(Route::has('register'))
            <p class="mt-6 text-center text-sm text-zinc-400">
                ¿No tienes cuenta?
                <a href="{{ route('register') }}" class="font-medium text-amber-400 hover:text-amber-300">Regístrate</a>
            </p>
        @endif
    </div>
</div>
@endsection

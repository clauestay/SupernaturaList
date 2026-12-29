@php($isEdit = isset($season))

<div class="space-y-5">
    <div>
        <label for="number" class="block text-sm font-medium text-zinc-300 mb-1">Número de temporada</label>
        <input id="number" type="number" min="1" max="100" name="number" value="{{ old('number', $season->number ?? '') }}"
               class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
    </div>

    <div>
        <label for="name" class="block text-sm font-medium text-zinc-300 mb-1">Nombre *</label>
        <input id="name" type="text" name="name" value="{{ old('name', $season->name ?? '') }}" required data-slug-source
               placeholder="Ej. Temporada 16"
               class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
    </div>

    <div>
        <label for="slug" class="block text-sm font-medium text-zinc-300 mb-1">URL amigable (slug) *</label>
        <input id="slug" type="text" name="slug" value="{{ old('slug', $season->slug ?? '') }}" required data-slug-target
               class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
    </div>

    <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-800">
        <a href="{{ route('admin.seasons.index') }}" class="rounded-xl border border-zinc-700 px-4 py-2 text-sm font-medium text-zinc-300 hover:bg-zinc-800">Cancelar</a>
        <button type="submit" class="rounded-xl bg-amber-500 px-5 py-2 text-sm font-semibold text-zinc-950 hover:bg-amber-400 transition cursor-pointer">
            {{ $isEdit ? 'Guardar cambios' : 'Crear temporada' }}
        </button>
    </div>
</div>

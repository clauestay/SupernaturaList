@php
    $isEdit = isset($character);
    $selectedSeasons = collect(old('seasons', $isEdit ? $character->seasons->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
    $currentStatus = old('status', $isEdit ? $character->status->value : \App\Enums\CharacterStatus::Draft->value);
    $currentDanger = old('danger_level', $isEdit ? $character->danger_level : '');
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label for="name" class="block text-sm font-medium text-zinc-300 mb-1">Nombre de la criatura *</label>
        <input id="name" type="text" name="name" value="{{ old('name', $character->name ?? '') }}" required data-slug-source
               class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
    </div>

    <div>
        <label for="slug" class="block text-sm font-medium text-zinc-300 mb-1">URL amigable (slug) *</label>
        <input id="slug" type="text" name="slug" value="{{ old('slug', $character->slug ?? '') }}" required data-slug-target
               class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
    </div>

    <div>
        <label for="category_id" class="block text-sm font-medium text-zinc-300 mb-1">Categoría *</label>
        <select id="category_id" name="category_id" required
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
            <option value="">Selecciona una categoría</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $character->category_id ?? 0) === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="danger_level" class="block text-sm font-medium text-zinc-300 mb-1">Nivel de peligro</label>
        <select id="danger_level" name="danger_level"
                class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
            <option value="">Sin especificar</option>
            @foreach(['Bajo', 'Medio', 'Alto', 'Apocalíptico'] as $level)
                <option value="{{ $level }}" @selected($currentDanger === $level)>{{ $level }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="mt-5">
    <span class="block text-sm font-medium text-zinc-300 mb-2">Estado de publicación *</span>
    <div class="flex flex-wrap gap-4">
        @foreach(\App\Enums\CharacterStatus::cases() as $statusCase)
            <label class="inline-flex items-center gap-2 rounded-xl border border-zinc-800 bg-zinc-950 px-4 py-2 text-sm text-zinc-200 cursor-pointer hover:border-zinc-700">
                <input type="radio" name="status" value="{{ $statusCase->value }}" @checked($currentStatus === $statusCase->value)
                       class="text-amber-500 focus:ring-amber-500 bg-zinc-900 border-zinc-700">
                <span>{{ $statusCase->label() }}</span>
            </label>
        @endforeach
    </div>
</div>

<div class="mt-5">
    <span class="block text-sm font-medium text-zinc-300 mb-2">Temporadas en las que aparece *</span>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2">
        @foreach($seasons as $season)
            <label class="inline-flex items-center gap-2 rounded-lg border border-zinc-800 bg-zinc-950 px-3 py-2 text-xs text-zinc-300 cursor-pointer hover:border-zinc-700">
                <input type="checkbox" name="seasons[]" value="{{ $season->id }}"
                       @checked(in_array($season->id, $selectedSeasons, true))
                       class="rounded border-zinc-700 bg-zinc-900 text-amber-500 focus:ring-amber-500">
                <span>{{ $season->name }}</span>
            </label>
        @endforeach
    </div>
</div>

<div class="mt-5">
    <label for="file" class="block text-sm font-medium text-zinc-300 mb-1">Imagen (JPG, PNG o WebP, máx. 2 MB)</label>
    <input id="file" type="file" name="file" accept="image/jpeg,image/png,image/webp" data-image-input
           class="block w-full text-sm text-zinc-400 file:mr-4 file:rounded-xl file:border-0 file:bg-zinc-800 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-zinc-200 hover:file:bg-zinc-700">

    <div id="image-preview-wrapper" class="mt-3 {{ ($isEdit && $character->image_url) ? '' : 'hidden' }}">
        <img id="image-preview" src="{{ $isEdit && $character->image_url ? $character->image_url : '' }}" alt="Vista previa"
             class="max-h-60 rounded-xl border border-zinc-800 object-cover">
    </div>

    @if($isEdit && $character->file)
        <label class="mt-3 inline-flex items-center gap-2 text-xs text-rose-300 cursor-pointer">
            <input type="checkbox" name="remove_file" value="1" class="rounded border-zinc-700 bg-zinc-900 text-rose-500">
            Eliminar imagen actual al guardar
        </label>
    @endif
</div>

<div class="mt-5">
    <label for="excerpt" class="block text-sm font-medium text-zinc-300 mb-1">Extracto breve</label>
    <textarea id="excerpt" name="excerpt" rows="2"
              class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">{{ old('excerpt', $character->excerpt ?? '') }}</textarea>
</div>

<div class="mt-5" data-markdown-editor data-preview-url="{{ route('admin.markdown.preview') }}">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
        <label for="body" class="block text-sm font-medium text-zinc-300">Descripción detallada (Markdown) *</label>
        <div class="flex items-center gap-1 text-xs">
            <button type="button" data-md-action="heading" class="rounded-lg border border-zinc-800 bg-zinc-900 px-2 py-1 text-zinc-300 hover:bg-zinc-800 cursor-pointer">H2</button>
            <button type="button" data-md-action="bold" class="rounded-lg border border-zinc-800 bg-zinc-900 px-2 py-1 font-bold text-zinc-300 hover:bg-zinc-800 cursor-pointer">B</button>
            <button type="button" data-md-action="italic" class="rounded-lg border border-zinc-800 bg-zinc-900 px-2 py-1 italic text-zinc-300 hover:bg-zinc-800 cursor-pointer">I</button>
            <button type="button" data-md-action="list" class="rounded-lg border border-zinc-800 bg-zinc-900 px-2 py-1 text-zinc-300 hover:bg-zinc-800 cursor-pointer">• Lista</button>
            <span class="mx-1 text-zinc-700">|</span>
            <button type="button" data-md-tab="write" class="rounded-lg px-2.5 py-1 font-medium bg-amber-500/20 text-amber-300 cursor-pointer">Escribir</button>
            <button type="button" data-md-tab="preview" class="rounded-lg px-2.5 py-1 font-medium text-zinc-400 hover:text-zinc-200 cursor-pointer">Vista previa</button>
        </div>
    </div>

    <textarea id="body" name="body" rows="12" required
              placeholder="## Historia&#10;...&#10;&#10;## Habilidades&#10;- ...&#10;&#10;## Debilidades&#10;- ..."
              class="w-full rounded-xl border border-zinc-700 bg-zinc-950 px-3.5 py-2.5 font-mono text-sm text-zinc-100 focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">{{ old('body', $character->body ?? '') }}</textarea>

    <div data-md-preview class="hidden min-h-64 rounded-xl border border-zinc-800 bg-zinc-950 p-5 prose prose-invert prose-amber max-w-none"></div>
</div>

<div class="mt-6 flex items-center justify-end gap-3 pt-4 border-t border-zinc-800">
    <a href="{{ route('admin.characters.index') }}" class="rounded-xl border border-zinc-700 px-4 py-2 text-sm font-medium text-zinc-300 hover:bg-zinc-800 transition">
        Cancelar
    </a>
    <button type="submit" class="rounded-xl bg-amber-500 px-5 py-2 text-sm font-semibold text-zinc-950 hover:bg-amber-400 transition cursor-pointer">
        {{ $isEdit ? 'Guardar cambios' : 'Crear criatura' }}
    </button>
</div>

<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CharacterStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCharacterRequest;
use App\Http\Requests\UpdateCharacterRequest;
use App\Models\Category;
use App\Models\Character;
use App\Models\Season;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CharacterController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Character::class);

        $user = $request->user();
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $characters = Character::query()
            ->with(['category', 'user'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($inner) use ($search): void {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($status, [CharacterStatus::Published->value, CharacterStatus::Draft->value], true),
                fn ($q) => $q->where('status', $status)
            )
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.characters.index', [
            'characters' => $characters,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Character::class);

        return view('admin.characters.create', [
            'categories' => Category::query()->orderBy('name')->get(),
            'seasons' => Season::query()->orderByRaw('COALESCE(number, id) ASC')->get(),
        ]);
    }

    public function store(StoreCharacterRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['seasons', 'file']);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('characters', 'public');
        }

        $character = $request->user()->characters()->create($data);
        $character->seasons()->sync($request->validated('seasons'));

        return redirect()
            ->route('admin.characters.index')
            ->with('info', 'Criatura creada con éxito.');
    }

    public function show(Character $character): View
    {
        Gate::authorize('view', $character);

        $character->load(['category', 'seasons', 'user']);

        return view('admin.characters.show', compact('character'));
    }

    public function edit(Character $character): View
    {
        Gate::authorize('update', $character);

        $character->load('seasons');

        return view('admin.characters.edit', [
            'character' => $character,
            'categories' => Category::query()->orderBy('name')->get(),
            'seasons' => Season::query()->orderByRaw('COALESCE(number, id) ASC')->get(),
        ]);
    }

    public function update(UpdateCharacterRequest $request, Character $character): RedirectResponse
    {
        Gate::authorize('update', $character);

        $data = $request->safe()->except(['seasons', 'file', 'remove_file']);

        if ($request->boolean('remove_file') && ! $request->hasFile('file')) {
            $this->deleteStoredImage($character->file);
            $data['file'] = null;
        }

        if ($request->hasFile('file')) {
            $this->deleteStoredImage($character->file);
            $data['file'] = $request->file('file')->store('characters', 'public');
        }

        $character->update($data);
        $character->seasons()->sync($request->validated('seasons'));

        return redirect()
            ->route('admin.characters.edit', $character)
            ->with('info', 'Criatura actualizada con éxito.');
    }

    public function destroy(Character $character): RedirectResponse
    {
        Gate::authorize('delete', $character);

        $this->deleteStoredImage($character->file);
        $character->delete();

        return redirect()
            ->route('admin.characters.index')
            ->with('info', 'Criatura eliminada correctamente.');
    }

    private function deleteStoredImage(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}

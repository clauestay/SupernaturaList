<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSeasonRequest;
use App\Http\Requests\UpdateSeasonRequest;
use App\Models\Season;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SeasonController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Season::class);

        $seasons = Season::query()
            ->withCount('characters')
            ->orderByRaw('COALESCE(number, id) ASC')
            ->paginate(15);

        return view('admin.seasons.index', compact('seasons'));
    }

    public function create(): View
    {
        Gate::authorize('create', Season::class);

        return view('admin.seasons.create');
    }

    public function store(StoreSeasonRequest $request): RedirectResponse
    {
        $season = Season::query()->create($request->validated());

        return redirect()
            ->route('admin.seasons.edit', $season)
            ->with('info', 'Temporada creada con éxito.');
    }

    public function show(Season $season): View
    {
        Gate::authorize('view', $season);

        $season->loadCount('characters');

        return view('admin.seasons.show', compact('season'));
    }

    public function edit(Season $season): View
    {
        Gate::authorize('update', $season);

        return view('admin.seasons.edit', compact('season'));
    }

    public function update(UpdateSeasonRequest $request, Season $season): RedirectResponse
    {
        Gate::authorize('update', $season);

        $season->update($request->validated());

        return redirect()
            ->route('admin.seasons.edit', $season)
            ->with('info', 'Temporada actualizada con éxito.');
    }

    public function destroy(Season $season): RedirectResponse
    {
        Gate::authorize('delete', $season);

        $season->delete();

        return redirect()
            ->route('admin.seasons.index')
            ->with('info', 'Temporada eliminada correctamente.');
    }
}

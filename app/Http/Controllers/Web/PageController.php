<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Character;
use App\Models\Season;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category', 'season', 'danger']);

        $characters = Character::query()
            ->published()
            ->with(['category', 'seasons'])
            ->filter($filters)
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('web.characters', [
            'characters' => $characters,
            'categories' => $this->sidebarCategories(),
            'seasons' => $this->sidebarSeasons(),
            'filters' => $filters,
            'activeCategory' => null,
            'activeSeason' => null,
        ]);
    }

    public function category(Request $request, Category $category): View
    {
        $filters = array_merge(
            $request->only(['search', 'season', 'danger']),
            ['category' => $category->slug]
        );

        $characters = Character::query()
            ->published()
            ->with(['category', 'seasons'])
            ->filter($filters)
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('web.characters', [
            'characters' => $characters,
            'categories' => $this->sidebarCategories(),
            'seasons' => $this->sidebarSeasons(),
            'filters' => $filters,
            'activeCategory' => $category,
            'activeSeason' => null,
        ]);
    }

    public function season(Request $request, Season $season): View
    {
        $filters = array_merge(
            $request->only(['search', 'category', 'danger']),
            ['season' => $season->slug]
        );

        $characters = Character::query()
            ->published()
            ->with(['category', 'seasons'])
            ->filter($filters)
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('web.characters', [
            'characters' => $characters,
            'categories' => $this->sidebarCategories(),
            'seasons' => $this->sidebarSeasons(),
            'filters' => $filters,
            'activeCategory' => null,
            'activeSeason' => $season,
        ]);
    }

    public function character(Character $character): View
    {
        abort_unless($character->isPublished(), 404);

        $character->load(['category', 'seasons', 'user']);

        $related = Character::query()
            ->published()
            ->with('category')
            ->where('category_id', $character->category_id)
            ->whereKeyNot($character->id)
            ->latest('id')
            ->limit(3)
            ->get();

        return view('web.character', [
            'character' => $character,
            'related' => $related,
        ]);
    }

    private function sidebarCategories()
    {
        return Category::query()
            ->withCount('publishedCharacters')
            ->orderBy('name')
            ->get();
    }

    private function sidebarSeasons()
    {
        return Season::query()
            ->withCount('publishedCharacters')
            ->orderByRaw('COALESCE(number, id) ASC')
            ->get();
    }
}

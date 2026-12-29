<?php

namespace App\Services;

use App\Enums\CharacterStatus;
use App\Models\Category;
use App\Models\Character;
use App\Models\Season;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class FandomWikiImporter
{
    public const API_URL = 'https://supernatural.fandom.com/es/api.php';

    /**
     * Fetch a single page summary and thumbnail from Supernatural Wiki (Fandom ES).
     *
     * @return array{title: string, extract: string, image_url: string|null, page_url: string}|null
     */
    public function fetchPage(string $title): ?array
    {
        try {
            $response = Http::timeout(15)
                ->retry(2, 300)
                ->withHeaders([
                    'User-Agent' => 'SupernaturaList/1.0 (https://github.com/clauestay/SupernaturaList)',
                ])
                ->get(self::API_URL, [
                    'action' => 'query',
                    'format' => 'json',
                    'formatversion' => 2,
                    'redirects' => 1,
                    'prop' => 'extracts|pageimages|info',
                    'inprop' => 'url',
                    'explaintext' => 1,
                    'exintro' => 1,
                    'piprop' => 'thumbnail',
                    'pithumbsize' => 800,
                    'titles' => $title,
                ]);
        } catch (ConnectionException) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $pages = $response->json('query.pages', []);
        $page = $pages[0] ?? null;

        if (! is_array($page) || ($page['missing'] ?? false) === true) {
            return null;
        }

        $extract = trim((string) ($page['extract'] ?? ''));
        if ($extract === '') {
            return null;
        }

        $pageTitle = (string) ($page['title'] ?? $title);

        return [
            'title' => $pageTitle,
            'extract' => $extract,
            'image_url' => $page['thumbnail']['source'] ?? null,
            'page_url' => (string) ($page['fullurl'] ?? 'https://supernatural.fandom.com/es/wiki/'.rawurlencode(str_replace(' ', '_', $pageTitle))),
        ];
    }

    /**
     * Fetch page titles belonging to a Spanish Fandom Wiki category.
     *
     * @return list<string>
     */
    public function fetchCategoryMembers(string $categoryName, int $limit = 15): array
    {
        $normalizedCategory = Str::startsWith($categoryName, 'Categoría:')
            ? $categoryName
            : 'Categoría:'.$categoryName;

        try {
            $response = Http::timeout(15)
                ->retry(2, 300)
                ->withHeaders([
                    'User-Agent' => 'SupernaturaList/1.0 (https://github.com/clauestay/SupernaturaList)',
                ])
                ->get(self::API_URL, [
                    'action' => 'query',
                    'format' => 'json',
                    'formatversion' => 2,
                    'list' => 'categorymembers',
                    'cmtitle' => $normalizedCategory,
                    'cmtype' => 'page',
                    'cmnamespace' => 0,
                    'cmlimit' => max(1, min(50, $limit)),
                ]);
        } catch (ConnectionException) {
            return [];
        }

        if (! $response->successful()) {
            return [];
        }

        $members = $response->json('query.categorymembers', []);

        return collect($members)
            ->pluck('title')
            ->filter(fn (mixed $title): bool => is_string($title) && $title !== '')
            ->values()
            ->all();
    }

    /**
     * Persist or update an imported wiki entry as a Character.
     *
     * @param  array{title: string, extract: string, image_url: string|null, page_url: string}  $pageData
     * @param  list<int>  $seasonNumbers
     */
    public function saveCharacter(
        array $pageData,
        User $author,
        Category $category,
        array $seasonNumbers = [1],
        string $dangerLevel = 'Medio',
        CharacterStatus $status = CharacterStatus::Published,
        bool $updateExisting = false,
    ): string {
        $slug = Str::slug($pageData['title']);
        if ($slug === '') {
            return 'skipped';
        }

        $existing = Character::query()->where('slug', $slug)->first();

        if ($existing && ! $updateExisting) {
            return 'skipped';
        }

        $excerpt = Str::limit(preg_replace('/\s+/', ' ', $pageData['extract']) ?? '', 280);
        $body = "## Resumen\n\n{$pageData['extract']}\n\n---\n\n*Fuente: [Supernatural Wiki (Fandom ES)]({$pageData['page_url']})*";

        $character = $existing ?? new Character;
        if (! $existing) {
            $character->user_id = $author->id;
        }

        $character->fill([
            'category_id' => $category->id,
            'name' => Str::limit($pageData['title'], 120, ''),
            'slug' => Str::limit($slug, 140, ''),
            'excerpt' => $excerpt,
            'body' => $body,
            'status' => $status,
            'danger_level' => $dangerLevel,
            'file' => $pageData['image_url'] ?? $character->file,
        ]);
        $character->save();

        $seasonIds = collect($seasonNumbers)
            ->map(function (int $number): Season {
                return Season::query()->firstOrCreate(
                    ['slug' => "temporada-{$number}"],
                    ['number' => $number, 'name' => "Temporada {$number}"]
                );
            })
            ->pluck('id')
            ->all();

        if ($seasonIds !== []) {
            $character->seasons()->syncWithoutDetaching($seasonIds);
        }

        return $existing ? 'updated' : 'created';
    }
}

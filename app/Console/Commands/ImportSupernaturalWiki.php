<?php

namespace App\Console\Commands;

use App\Enums\CharacterStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\User;
use App\Services\FandomWikiImporter;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportSupernaturalWiki extends Command
{
    protected $signature = 'supernatural:import
        {--titles= : Títulos separados por comas a importar desde Fandom ES}
        {--category=Monstruos : Categoría local para asignar cuando se usa --titles o --fandom-category}
        {--fandom-category= : Importar páginas desde una categoría de Supernatural Wiki en español}
        {--limit=15 : Máximo de entradas a obtener de una categoría de Fandom}
        {--draft : Guardar las entradas importadas como borrador}
        {--update : Actualizar registros existentes si coinciden por slug}
        {--dry-run : Mostrar qué se importaría sin guardar cambios}';

    protected $description = 'Importa criaturas y personajes en español desde Supernatural Wiki (Fandom ES)';

    /**
     * Curated default list of iconic entries mapped to local categories, seasons, and danger levels.
     *
     * @var list<array{title: string, category: string, seasons: list<int>, danger: string}>
     */
    private const DEFAULT_ENTRIES = [
        ['title' => 'Vampiro', 'category' => 'Monstruos', 'seasons' => [1, 2, 6, 7], 'danger' => 'Alto'],
        ['title' => 'Licántropo', 'category' => 'Monstruos', 'seasons' => [2, 8, 9], 'danger' => 'Alto'],
        ['title' => 'Djinn', 'category' => 'Monstruos', 'seasons' => [2, 6], 'danger' => 'Alto'],
        ['title' => 'Fantasmas', 'category' => 'Fantasmas y Espíritus', 'seasons' => [1, 2, 3, 4], 'danger' => 'Medio'],
        ['title' => 'Ángeles', 'category' => 'Ángeles', 'seasons' => [4, 5, 6, 9], 'danger' => 'Alto'],
        ['title' => 'Demonios', 'category' => 'Demonios', 'seasons' => [1, 2, 3, 4], 'danger' => 'Alto'],
        ['title' => 'Abaddon', 'category' => 'Demonios', 'seasons' => [8, 9], 'danger' => 'Apocalíptico'],
        ['title' => 'Gabriel', 'category' => 'Ángeles', 'seasons' => [2, 3, 5, 13], 'danger' => 'Apocalíptico'],
        ['title' => 'Metatron', 'category' => 'Ángeles', 'seasons' => [8, 9, 10, 11], 'danger' => 'Alto'],
        ['title' => 'Muerte', 'category' => 'Entidades Primordiales', 'seasons' => [5, 6, 7, 9, 10], 'danger' => 'Apocalíptico'],
        ['title' => 'Ruby', 'category' => 'Demonios', 'seasons' => [3, 4], 'danger' => 'Alto'],
        ['title' => 'Rowena MacLeod', 'category' => 'Monstruos', 'seasons' => [10, 11, 12, 13, 14, 15], 'danger' => 'Alto'],
        ['title' => 'Parcas', 'category' => 'Fantasmas y Espíritus', 'seasons' => [1, 4, 6, 11], 'danger' => 'Alto'],
        ['title' => 'Jack Kline', 'category' => 'Ángeles', 'seasons' => [12, 13, 14, 15], 'danger' => 'Apocalíptico'],
    ];

    public function handle(FandomWikiImporter $importer): int
    {
        $author = $this->resolveAuthor();
        if (! $author) {
            $this->error('No existe ningún usuario en la base de datos. Ejecuta primero las migraciones y el seeder.');

            return self::FAILURE;
        }

        $status = $this->option('draft') ? CharacterStatus::Draft : CharacterStatus::Published;
        $updateExisting = (bool) $this->option('update');
        $dryRun = (bool) $this->option('dry-run');

        $queue = $this->buildQueue($importer);
        if ($queue === []) {
            $this->warn('No se encontraron títulos para importar.');

            return self::SUCCESS;
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $missing = 0;

        $this->info('Consultando Supernatural Wiki (Fandom ES)...');

        foreach ($queue as $item) {
            $pageData = $importer->fetchPage($item['title']);

            if (! $pageData) {
                $this->line("  <fg=yellow>–</> No encontrado en Fandom ES: {$item['title']}");
                $missing++;

                continue;
            }

            if ($dryRun) {
                $imageNote = $pageData['image_url'] ? 'con imagen' : 'sin imagen';
                $this->line("  <fg=cyan>○</> [dry-run] {$pageData['title']} → {$item['category']} ({$imageNote})");

                continue;
            }

            $category = Category::query()->firstOrCreate(
                ['slug' => Str::slug($item['category'])],
                ['name' => $item['category']]
            );

            $result = $importer->saveCharacter(
                pageData: $pageData,
                author: $author,
                category: $category,
                seasonNumbers: $item['seasons'],
                dangerLevel: $item['danger'],
                status: $status,
                updateExisting: $updateExisting,
            );

            match ($result) {
                'created' => $created++,
                'updated' => $updated++,
                default => $skipped++,
            };

            $this->line("  <fg=green>✓</> {$pageData['title']} ({$result})");
        }

        $this->newLine();
        $this->info("Resumen: {$created} creados, {$updated} actualizados, {$skipped} omitidos, {$missing} no encontrados.");

        return self::SUCCESS;
    }

    /**
     * @return list<array{title: string, category: string, seasons: list<int>, danger: string}>
     */
    private function buildQueue(FandomWikiImporter $importer): array
    {
        $titlesOption = trim((string) $this->option('titles'));
        $fandomCategory = trim((string) $this->option('fandom-category'));
        $defaultCategory = trim((string) $this->option('category')) ?: 'Monstruos';

        if ($titlesOption !== '') {
            return collect(explode(',', $titlesOption))
                ->map(fn (string $title): string => trim($title))
                ->filter()
                ->map(fn (string $title): array => [
                    'title' => $title,
                    'category' => $defaultCategory,
                    'seasons' => [1],
                    'danger' => 'Medio',
                ])
                ->values()
                ->all();
        }

        if ($fandomCategory !== '') {
            $limit = (int) $this->option('limit');
            $titles = $importer->fetchCategoryMembers($fandomCategory, $limit);

            return collect($titles)
                ->map(fn (string $title): array => [
                    'title' => $title,
                    'category' => $defaultCategory,
                    'seasons' => [1],
                    'danger' => 'Medio',
                ])
                ->values()
                ->all();
        }

        return self::DEFAULT_ENTRIES;
    }

    private function resolveAuthor(): ?User
    {
        return User::query()->where('role', UserRole::Admin)->first()
            ?? User::query()->first();
    }
}

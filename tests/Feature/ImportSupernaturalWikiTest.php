<?php

namespace Tests\Feature;

use App\Enums\CharacterStatus;
use App\Models\Character;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ImportSupernaturalWikiTest extends TestCase
{
    use RefreshDatabase;

    public function test_imports_character_by_title_from_fandom_es_api(): void
    {
        User::factory()->admin()->create();

        Http::fake([
            'supernatural.fandom.com/es/api.php*' => Http::response([
                'query' => [
                    'pages' => [
                        [
                            'title' => 'Vampiro',
                            'extract' => 'Los vampiros son criaturas nocturnas que se alimentan de sangre humana.',
                            'fullurl' => 'https://supernatural.fandom.com/es/wiki/Vampiro',
                            'thumbnail' => [
                                'source' => 'https://static.wikia.nocookie.net/supernatural/images/vampiro.jpg',
                            ],
                        ],
                    ],
                ],
            ]),
        ]);

        $this->artisan('supernatural:import', [
            '--titles' => 'Vampiro',
            '--category' => 'Monstruos',
        ])->assertExitCode(0);

        $character = Character::query()->where('slug', 'vampiro')->firstOrFail();

        $this->assertSame('Vampiro', $character->name);
        $this->assertSame(CharacterStatus::Published, $character->status);
        $this->assertSame('https://static.wikia.nocookie.net/supernatural/images/vampiro.jpg', $character->file);
        $this->assertSame($character->file, $character->image_url);
        $this->assertStringContainsString('Supernatural Wiki (Fandom ES)', $character->body);
    }

    public function test_skips_existing_entries_unless_update_flag_is_passed(): void
    {
        $admin = User::factory()->admin()->create();

        Character::factory()->create([
            'user_id' => $admin->id,
            'name' => 'Djinn Original',
            'slug' => 'djinn',
            'excerpt' => 'Texto local original',
        ]);

        Http::fake([
            'supernatural.fandom.com/es/api.php*' => Http::response([
                'query' => [
                    'pages' => [
                        [
                            'title' => 'Djinn',
                            'extract' => 'Texto actualizado desde Fandom ES.',
                            'fullurl' => 'https://supernatural.fandom.com/es/wiki/Djinn',
                        ],
                    ],
                ],
            ]),
        ]);

        $this->artisan('supernatural:import', ['--titles' => 'Djinn'])->assertExitCode(0);
        $this->assertDatabaseHas('characters', ['slug' => 'djinn', 'name' => 'Djinn Original']);

        $this->artisan('supernatural:import', ['--titles' => 'Djinn', '--update' => true])->assertExitCode(0);
        $this->assertDatabaseHas('characters', ['slug' => 'djinn', 'name' => 'Djinn']);
    }

    public function test_imports_pages_from_a_fandom_category(): void
    {
        User::factory()->admin()->create();

        Http::fake([
            'supernatural.fandom.com/es/api.php*list=categorymembers*' => Http::response([
                'query' => [
                    'categorymembers' => [
                        ['title' => 'Abaddon'],
                    ],
                ],
            ]),
            'supernatural.fandom.com/es/api.php*' => Http::response([
                'query' => [
                    'pages' => [
                        [
                            'title' => 'Abaddon',
                            'extract' => 'Caballero del Infierno extremadamente poderosa.',
                            'fullurl' => 'https://supernatural.fandom.com/es/wiki/Abaddon',
                        ],
                    ],
                ],
            ]),
        ]);

        $this->artisan('supernatural:import', [
            '--fandom-category' => 'Demonios',
            '--category' => 'Demonios',
            '--limit' => 5,
            '--draft' => true,
        ])->assertExitCode(0);

        $character = Character::query()->where('slug', 'abaddon')->firstOrFail();
        $this->assertSame(CharacterStatus::Draft, $character->status);
        $this->assertSame('Demonios', $character->category->name);
    }

    public function test_dry_run_does_not_persist_records(): void
    {
        User::factory()->admin()->create();

        Http::fake([
            'supernatural.fandom.com/es/api.php*' => Http::response([
                'query' => [
                    'pages' => [
                        [
                            'title' => 'Gabriel',
                            'extract' => 'Arcángel bromista.',
                            'fullurl' => 'https://supernatural.fandom.com/es/wiki/Gabriel',
                        ],
                    ],
                ],
            ]),
        ]);

        $this->artisan('supernatural:import', [
            '--titles' => 'Gabriel',
            '--dry-run' => true,
        ])->assertExitCode(0);

        $this->assertDatabaseMissing('characters', ['slug' => 'gabriel']);
    }
}

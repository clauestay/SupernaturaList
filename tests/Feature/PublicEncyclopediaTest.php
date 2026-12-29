<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Character;
use App\Models\Season;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicEncyclopediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_only_published_characters(): void
    {
        $published = Character::factory()->published()->create(['name' => 'Azazel']);
        $draft = Character::factory()->draft()->create(['name' => 'Borrador Oculto']);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee($published->name)
            ->assertDontSee($draft->name);
    }

    public function test_legacy_index_route_redirects_to_home(): void
    {
        $this->get('/index')->assertRedirect('/');
    }

    public function test_published_character_is_accessible_and_strips_xss_html(): void
    {
        $character = Character::factory()->published()->create([
            'name' => 'Castiel',
            'slug' => 'castiel',
            'body' => "## Historia\n\n<script>alert('xss')</script>\n\n**Ángel del Señor**",
        ]);

        $response = $this->get(route('character.show', $character));

        $response->assertOk()
            ->assertSee('Castiel')
            ->assertSee('<strong>Ángel del Señor</strong>', false)
            ->assertDontSee('<script>', false);
    }

    public function test_draft_character_returns_404_on_public_route(): void
    {
        $draft = Character::factory()->draft()->create(['slug' => 'criatura-secreta']);

        $this->get(route('character.show', $draft))->assertNotFound();
    }

    public function test_unknown_character_slug_returns_404(): void
    {
        $this->get('/criaturas/no-existe')->assertNotFound();
    }

    public function test_filtering_by_category_season_and_search(): void
    {
        $demons = Category::factory()->create(['name' => 'Demonios', 'slug' => 'demonios']);
        $angels = Category::factory()->create(['name' => 'Ángeles', 'slug' => 'angeles']);
        $season1 = Season::factory()->create(['number' => 1, 'name' => 'Temporada 1', 'slug' => 'temporada-1']);
        $season4 = Season::factory()->create(['number' => 4, 'name' => 'Temporada 4', 'slug' => 'temporada-4']);

        $azazel = Character::factory()->published()->create([
            'name' => 'Azazel',
            'category_id' => $demons->id,
            'danger_level' => 'Apocalíptico',
        ]);
        $azazel->seasons()->attach($season1);

        $castiel = Character::factory()->published()->create([
            'name' => 'Castiel',
            'category_id' => $angels->id,
            'danger_level' => 'Alto',
        ]);
        $castiel->seasons()->attach($season4);

        $this->get(route('category.show', $demons))
            ->assertOk()
            ->assertSee('Azazel')
            ->assertDontSee('Castiel');

        $this->get(route('season.show', $season4))
            ->assertOk()
            ->assertSee('Castiel')
            ->assertDontSee('Azazel');

        $this->get(route('home', ['search' => 'Azazel', 'danger' => 'Apocalíptico']))
            ->assertOk()
            ->assertSee('Azazel')
            ->assertDontSee('Castiel');
    }
}

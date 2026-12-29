<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Season;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTaxonomySecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_categories_or_seasons_admin(): void
    {
        $this->get(route('admin.categories.index'))->assertRedirect(route('login'));
        $this->get(route('admin.seasons.index'))->assertRedirect(route('login'));
    }

    public function test_non_admin_editors_are_forbidden_from_managing_categories_and_seasons(): void
    {
        $editor = User::factory()->create();
        $category = Category::factory()->create();
        $season = Season::factory()->create();

        $this->actingAs($editor)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.categories.store'), ['name' => 'Test'])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.categories.destroy', $category))->assertForbidden();

        $this->actingAs($editor)->get(route('admin.seasons.index'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.seasons.store'), ['name' => 'Temp 99'])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.seasons.destroy', $season))->assertForbidden();
    }

    public function test_admin_can_crud_categories_and_seasons(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Dioses Paganos',
                'slug' => '',
                'body' => 'Deidades antiguas adoradas en distintas culturas.',
            ])
            ->assertRedirect();

        $category = Category::query()->where('slug', 'dioses-paganos')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Deidades Paganas',
                'slug' => 'deidades-paganas',
                'body' => 'Actualizado',
            ])
            ->assertRedirect(route('admin.categories.edit', $category));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'slug' => 'deidades-paganas']);

        $this->actingAs($admin)
            ->post(route('admin.seasons.store'), [
                'number' => 16,
                'name' => 'Temporada 16',
                'slug' => '',
            ])
            ->assertRedirect();

        $season = Season::query()->where('slug', 'temporada-16')->firstOrFail();
        $this->assertSame(16, $season->number);

        $this->actingAs($admin)
            ->delete(route('admin.seasons.destroy', $season))
            ->assertRedirect(route('admin.seasons.index'));

        $this->assertDatabaseMissing('seasons', ['id' => $season->id]);
    }
}

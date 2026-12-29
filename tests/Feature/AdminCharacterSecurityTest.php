<?php

namespace Tests\Feature;

use App\Enums\CharacterStatus;
use App\Models\Category;
use App\Models\Character;
use App\Models\Season;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCharacterSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_admin_characters_routes(): void
    {
        $character = Character::factory()->create();

        $this->get(route('admin.characters.index'))->assertRedirect(route('login'));
        $this->get(route('admin.characters.create'))->assertRedirect(route('login'));
        $this->post(route('admin.characters.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.characters.edit', $character))->assertRedirect(route('login'));
        $this->put(route('admin.characters.update', $character), [])->assertRedirect(route('login'));
        $this->delete(route('admin.characters.destroy', $character))->assertRedirect(route('login'));
    }

    public function test_editor_can_create_character_with_image_and_cannot_spoof_user_id(): void
    {
        Storage::fake('public');

        $editor = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = Category::factory()->create();
        $season = Season::factory()->create();

        $response = $this->actingAs($editor)->post(route('admin.characters.store'), [
            'user_id' => $otherUser->id,
            'category_id' => $category->id,
            'name' => 'Wendigo del Bosque',
            'slug' => '',
            'excerpt' => 'Criatura veloz y temible.',
            'body' => '## Debilidades\n\n- Fuego',
            'status' => CharacterStatus::Published->value,
            'danger_level' => 'Medio',
            'seasons' => [$season->id],
            'file' => UploadedFile::fake()->image('wendigo.jpg', 600, 400),
        ]);

        $response->assertRedirect(route('admin.characters.index'));

        $character = Character::query()->where('slug', 'wendigo-del-bosque')->firstOrFail();

        $this->assertSame($editor->id, $character->user_id);
        $this->assertNotNull($character->file);
        Storage::disk('public')->assertExists($character->file);
        $this->assertTrue($character->seasons->contains($season));
    }

    public function test_non_image_file_upload_is_rejected(): void
    {
        Storage::fake('public');

        $editor = User::factory()->create();
        $category = Category::factory()->create();
        $season = Season::factory()->create();

        $response = $this->actingAs($editor)->post(route('admin.characters.store'), [
            'category_id' => $category->id,
            'name' => 'Archivo Malicioso',
            'slug' => 'archivo-malicioso',
            'body' => 'Contenido',
            'status' => CharacterStatus::Draft->value,
            'seasons' => [$season->id],
            'file' => UploadedFile::fake()->create('exploit.php', 10, 'application/x-httpd-php'),
        ]);

        $response->assertSessionHasErrors('file');
        $this->assertDatabaseMissing('characters', ['slug' => 'archivo-malicioso']);
    }

    public function test_editor_cannot_view_edit_or_delete_another_users_character(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->create();
        $season = Season::factory()->create();
        $storedPath = UploadedFile::fake()->image('owner.jpg')->store('characters', 'public');

        $character = Character::factory()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'file' => $storedPath,
        ]);
        $character->seasons()->attach($season);

        $this->actingAs($intruder)
            ->get(route('admin.characters.show', $character))
            ->assertForbidden();

        $this->actingAs($intruder)
            ->get(route('admin.characters.edit', $character))
            ->assertForbidden();

        $this->actingAs($intruder)
            ->put(route('admin.characters.update', $character), [
                'category_id' => $category->id,
                'name' => 'Hackeado',
                'slug' => $character->slug,
                'body' => 'Hack',
                'status' => CharacterStatus::Published->value,
                'seasons' => [$season->id],
            ])
            ->assertForbidden();

        // Authorization MUST run before deletion: record and image must survive!
        $this->actingAs($intruder)
            ->delete(route('admin.characters.destroy', $character))
            ->assertForbidden();

        $this->assertDatabaseHas('characters', ['id' => $character->id]);
        Storage::disk('public')->assertExists($storedPath);
    }

    public function test_owner_can_replace_image_and_delete_character_cleaning_storage(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $category = Category::factory()->create();
        $season = Season::factory()->create();
        $oldImage = UploadedFile::fake()->image('old.jpg')->store('characters', 'public');

        $character = Character::factory()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'file' => $oldImage,
        ]);
        $character->seasons()->attach($season);

        $this->actingAs($owner)->put(route('admin.characters.update', $character), [
            'category_id' => $category->id,
            'name' => 'Nombre Actualizado',
            'slug' => $character->slug,
            'body' => 'Descripción actualizada',
            'status' => CharacterStatus::Published->value,
            'seasons' => [$season->id],
            'file' => UploadedFile::fake()->image('new.png', 300, 300),
        ])->assertRedirect(route('admin.characters.edit', $character));

        $character->refresh();
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($character->file);

        $newImage = $character->file;

        $this->actingAs($owner)
            ->delete(route('admin.characters.destroy', $character))
            ->assertRedirect(route('admin.characters.index'));

        $this->assertDatabaseMissing('characters', ['id' => $character->id]);
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_admin_can_manage_any_users_character(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $character = Character::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($admin)
            ->get(route('admin.characters.edit', $character))
            ->assertOk();

        $this->actingAs($admin)
            ->delete(route('admin.characters.destroy', $character))
            ->assertRedirect(route('admin.characters.index'));

        $this->assertDatabaseMissing('characters', ['id' => $character->id]);
    }
}

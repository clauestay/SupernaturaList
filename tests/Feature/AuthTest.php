<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_register_views_render(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Iniciar sesión');
        $this->get(route('register'))->assertOk()->assertSee('Crear cuenta');
    }

    public function test_new_user_registration_assigns_editor_role_by_default(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Dean Winchester',
            'email' => 'dean@supernaturalist.local',
            'password' => 'SuperSecret123!',
            'password_confirmation' => 'SuperSecret123!',
            'role' => UserRole::Admin->value, // attempt privilege escalation
        ]);

        $response->assertRedirect('/admin/characters');

        $user = User::query()->where('email', 'dean@supernaturalist.local')->firstOrFail();
        $this->assertSame(UserRole::Editor, $user->role);
        $this->assertFalse($user->isAdmin());
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create(['password' => 'SecretPass123!']);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'SecretPass123!',
        ])->assertRedirect('/admin/characters');

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();
    }
}

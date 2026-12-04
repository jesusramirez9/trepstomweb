<?php

namespace Tests\Feature\Auth;

use App\AdminRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_login_screen_renders_in_spanish(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Iniciar sesión')
            ->assertSee('¿Olvidaste tu contraseña?')
            ->assertSee('Recordarme');
    }

    public function test_team_members_can_log_in_and_land_on_the_admin(): void
    {
        $user = User::factory()->withRole(AdminRole::Ventas)->create();

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_the_email_is_case_insensitive(): void
    {
        $user = User::factory()->create(['email' => 'ventas@trepstom.com']);

        $this->post(route('login'), ['email' => 'Ventas@Trepstom.com', 'password' => 'password']);

        $this->assertAuthenticatedAs($user);
    }

    public function test_a_wrong_password_shows_a_spanish_error(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))
            ->post(route('login'), ['email' => $user->email, 'password' => 'incorrecta'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Estas credenciales no coinciden con nuestros registros.']);

        $this->assertGuest();
    }

    public function test_invited_users_cannot_log_in_until_they_set_their_password(): void
    {
        $user = User::factory()->invited()->create();

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'Aún no defines tu contraseña. Usa el enlace del correo de invitación.']);

        $this->assertGuest();
    }

    public function test_logged_in_users_visiting_login_go_to_the_admin(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_logging_out_returns_to_the_login_screen(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Cerraste sesión.');

        $this->assertGuest();
    }

    public function test_registration_and_two_factor_routes_are_disabled(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/two-factor-challenge')->assertNotFound();
    }
}

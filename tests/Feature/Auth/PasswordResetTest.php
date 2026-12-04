<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\RestablecerContrasena;
use App\UserStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_forgot_password_screen_renders(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('¿Olvidaste tu contraseña?')
            ->assertSee('Enviar enlace');
    }

    public function test_a_reset_link_is_emailed(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status');

        Notification::assertSentTo($user, RestablecerContrasena::class);
    }

    public function test_the_reset_screen_shows_the_invitation_copy_for_invited_users(): void
    {
        $user = User::factory()->invited()->create();
        $token = Password::createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Define tu contraseña')
            ->assertSee('Crear contraseña');
    }

    public function test_the_reset_screen_shows_the_regular_copy_for_active_users(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Crea una nueva contraseña')
            ->assertDontSee('Define tu contraseña');
    }

    public function test_setting_the_password_activates_an_invited_user(): void
    {
        $user = User::factory()->invited()->create();
        $token = Password::createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'nueva-clave-segura',
            'password_confirmation' => 'nueva-clave-segura',
        ])->assertRedirect(route('login'));

        $user->refresh();
        $this->assertSame(UserStatus::Activo, $user->status);
        $this->assertTrue(Hash::check('nueva-clave-segura', $user->password));

        $this->post(route('login'), ['email' => $user->email, 'password' => 'nueva-clave-segura']);
        $this->assertAuthenticatedAs($user);
    }
}

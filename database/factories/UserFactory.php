<?php

namespace Database\Factories;

use App\AdminRole;
use App\Models\User;
use App\Services\TeamPermissions;
use App\UserStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'status' => UserStatus::Activo,
        ];
    }

    /**
     * Usuario invitado que aún no define su contraseña.
     */
    public function invited(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => UserStatus::Invitado,
            'invited_at' => now(),
        ]);
    }

    /**
     * Asigna un rol del equipo (lo crea con sus permisos si aún no existe).
     */
    public function withRole(AdminRole $role): static
    {
        return $this->afterCreating(function (User $user) use ($role): void {
            app(TeamPermissions::class)->ensureRole($role);

            $user->assignRole($role->value);
        });
    }

    /**
     * Administrador titular: no se puede editar desde Usuarios.
     */
    public function owner(): static
    {
        return $this->state(fn (array $attributes) => ['is_owner' => true])
            ->withRole(AdminRole::Administrador);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}

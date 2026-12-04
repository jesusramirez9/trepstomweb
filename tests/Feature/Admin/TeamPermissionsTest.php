<?php

namespace Tests\Feature\Admin;

use App\AdminPermission;
use App\AdminRole;
use App\Models\User;
use App\Services\TeamPermissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamPermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_roles_start_with_the_initial_matrix(): void
    {
        $sales = User::factory()->withRole(AdminRole::Ventas)->create();
        $support = User::factory()->withRole(AdminRole::Soporte)->create();

        $this->assertTrue($sales->canAccess(AdminPermission::ClientesVer));
        $this->assertTrue($sales->canAccess(AdminPermission::PropuestasGestionar));
        $this->assertTrue($sales->canAccess(AdminPermission::PlantillasEditar));
        $this->assertFalse($sales->canAccess(AdminPermission::FinanzasVer));
        $this->assertFalse($sales->canAccess(AdminPermission::ContrasenasVer));
        $this->assertFalse($sales->canAccess(AdminPermission::UsuariosGestionar));

        $this->assertTrue($support->canAccess(AdminPermission::ClientesVer));
        $this->assertTrue($support->canAccess(AdminPermission::ContrasenasVer));
        $this->assertFalse($support->canAccess(AdminPermission::PropuestasGestionar));
    }

    public function test_the_administrator_always_keeps_every_permission(): void
    {
        $admin = User::factory()->withRole(AdminRole::Administrador)->create();

        app(TeamPermissions::class)->sync(AdminRole::Administrador, []);

        foreach (AdminPermission::cases() as $permission) {
            $this->assertTrue($admin->fresh()?->canAccess($permission), $permission->value);
        }
    }

    public function test_the_matrix_of_other_roles_can_be_edited(): void
    {
        $support = User::factory()->withRole(AdminRole::Soporte)->create();

        app(TeamPermissions::class)->sync(AdminRole::Soporte, [AdminPermission::FinanzasVer]);

        $support = $support->fresh();
        $this->assertTrue($support?->canAccess(AdminPermission::FinanzasVer));
        $this->assertFalse($support?->canAccess(AdminPermission::ContrasenasVer));
    }

    public function test_existing_roles_are_not_reset_when_ensured_again(): void
    {
        $teamPermissions = app(TeamPermissions::class);
        $teamPermissions->ensureRole(AdminRole::Ventas);
        $teamPermissions->sync(AdminRole::Ventas, [AdminPermission::ClientesVer]);

        $teamPermissions->ensureRole(AdminRole::Ventas);

        $sales = User::factory()->withRole(AdminRole::Ventas)->create();
        $this->assertFalse($sales->canAccess(AdminPermission::PropuestasGestionar));
    }
}

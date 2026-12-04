<?php

namespace Tests\Feature\Admin;

use App\AdminPermission;
use App\AdminRole;
use App\Livewire\Admin\Users;
use App\Models\User;
use App\Notifications\InvitacionEquipo;
use App\UserStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class TeamUsersTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->owner()->withRole(AdminRole::Administrador)->create();
    }

    public function test_inviting_a_user_sends_the_invitation_with_its_role(): void
    {
        Notification::fake();

        Livewire::actingAs($this->owner)
            ->test(Users::class)
            ->call('openInvite')
            ->set('name', 'Camila Rojas')
            ->set('email', 'camila@trepstom.com')
            ->set('role', 'soporte')
            ->call('invite')
            ->assertHasNoErrors();

        $invited = User::query()->where('email', 'camila@trepstom.com')->sole();
        $this->assertSame(UserStatus::Invitado, $invited->status);
        $this->assertSame(AdminRole::Soporte, $invited->adminRole());
        Notification::assertSentTo($invited, InvitacionEquipo::class);
    }

    public function test_the_owner_cannot_be_edited(): void
    {
        Livewire::actingAs($this->owner)
            ->test(Users::class)
            ->call('changeRole', $this->owner->id, 'ventas')
            ->assertForbidden();
    }

    public function test_permissions_can_be_toggled_except_for_administrators(): void
    {
        $seller = User::factory()->withRole(AdminRole::Ventas)->create();
        $this->assertFalse($seller->canAccess(AdminPermission::FinanzasVer));

        $component = Livewire::actingAs($this->owner)->test(Users::class)->call('togglePermission', 'ventas', 'finanzas.ver');
        $this->assertTrue($seller->fresh()?->canAccess(AdminPermission::FinanzasVer));

        $component->call('togglePermission', 'administrador', 'finanzas.ver')->assertForbidden();
    }

    public function test_only_user_managers_open_the_screen(): void
    {
        $this->actingAs(User::factory()->withRole(AdminRole::Ventas)->create())
            ->get(route('admin.users'))
            ->assertForbidden();
    }
}

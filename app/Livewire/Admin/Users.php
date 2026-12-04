<?php

namespace App\Livewire\Admin;

use App\AdminPermission;
use App\AdminRole;
use App\Livewire\Concerns\RequiereMiembroDelEquipo;
use App\Models\User;
use App\Notifications\InvitacionEquipo;
use App\Services\ActivityRecorder;
use App\Services\TeamPermissions;
use App\UserStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Role;

/**
 * Equipo, invitaciones y matriz de permisos por rol. El titular no se puede editar
 * y el rol Administrador conserva siempre todos los permisos.
 */
#[Layout('layouts::admin')]
#[Title('Usuarios')]
class Users extends Component
{
    use RequiereMiembroDelEquipo;

    public bool $showInvite = false;

    public string $name = '';

    public string $email = '';

    public string $role = 'ventas';

    public function mount(): void
    {
        $this->ensureCanManage();
    }

    public function openInvite(): void
    {
        $this->ensureCanManage();
        $this->reset('name', 'email', 'role');
        $this->resetValidation();
        $this->showInvite = true;
    }

    public function invite(ActivityRecorder $activity): void
    {
        $this->ensureCanManage();

        $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'role' => ['required', Rule::enum(AdminRole::class)],
        ], [
            'email.unique' => 'Ya hay un usuario con ese correo.',
        ], ['name' => 'nombre', 'email' => 'correo', 'role' => 'rol']);

        $user = User::query()->create([
            'name' => trim($this->name),
            'email' => Str::lower($this->email),
            'password' => Str::random(40),
            'status' => UserStatus::Invitado,
            'invited_at' => now(),
        ]);
        $user->assignRole(app(TeamPermissions::class)->ensureRole(AdminRole::from($this->role)));

        $user->notify(new InvitacionEquipo(Password::broker('users')->createToken($user), $this->teamMember()->name));
        $activity->audit('usuarios.invitar', $user, 'Invitó a '.$user->email.' como '.AdminRole::from($this->role)->label());

        $this->showInvite = false;
        $this->dispatch('toast', message: 'Invitación enviada a '.$user->email);
    }

    public function resendInvite(int $userId): void
    {
        $this->ensureCanManage();

        $user = User::query()->where('status', UserStatus::Invitado)->findOrFail($userId);
        $user->notify(new InvitacionEquipo(Password::broker('users')->createToken($user), $this->teamMember()->name));
        $user->update(['invited_at' => now()]);

        $this->dispatch('toast', message: 'Invitación reenviada a '.$user->email);
    }

    public function changeRole(int $userId, string $role, ActivityRecorder $activity): void
    {
        $this->ensureCanManage();

        $user = User::query()->findOrFail($userId);
        abort_if($user->is_owner, 403, 'El titular no se puede editar.');

        $newRole = AdminRole::tryFrom($role) ?? abort(422);
        $user->syncRoles([app(TeamPermissions::class)->ensureRole($newRole)]);
        $activity->audit('usuarios.rol', $user, 'Cambió el rol de '.$user->email.' a '.$newRole->label());

        $this->dispatch('toast', message: $user->name.' ahora es '.$newRole->label());
    }

    public function togglePermission(string $role, string $permission, ActivityRecorder $activity): void
    {
        $this->ensureCanManage();

        $adminRole = AdminRole::tryFrom($role) ?? abort(422);
        $adminPermission = AdminPermission::tryFrom($permission) ?? abort(422);
        abort_if($adminRole === AdminRole::Administrador, 403);

        $current = $this->permissionsOf($adminRole);
        $next = in_array($adminPermission, $current, true)
            ? array_values(array_filter($current, fn (AdminPermission $item): bool => $item !== $adminPermission))
            : [...$current, $adminPermission];

        app(TeamPermissions::class)->sync($adminRole, $next);
        $activity->audit('usuarios.permisos', null, 'Permiso "'.$adminPermission->label().'" '.(in_array($adminPermission, $next, true) ? 'activado' : 'desactivado').' para '.$adminRole->label());

        $this->dispatch('toast', message: 'Permisos de '.$adminRole->label().' actualizados');
    }

    public function render(): View
    {
        $matrix = [];

        foreach (AdminRole::cases() as $adminRole) {
            $matrix[$adminRole->value] = array_map(fn (AdminPermission $permission): string => $permission->value, $this->permissionsOf($adminRole));
        }

        return view('livewire.admin.users', [
            'users' => User::query()->with('roles')->orderByDesc('is_owner')->orderBy('name')->get(),
            'roles' => AdminRole::cases(),
            'permissions' => AdminPermission::cases(),
            'matrix' => $matrix,
        ]);
    }

    /**
     * @return list<AdminPermission>
     */
    private function permissionsOf(AdminRole $adminRole): array
    {
        if ($adminRole === AdminRole::Administrador) {
            return AdminPermission::cases();
        }

        $role = Role::query()->where('name', $adminRole->value)->where('guard_name', TeamPermissions::GUARD)->first();

        if (! $role instanceof Role) {
            return [];
        }

        return array_values(array_filter(array_map(
            fn (string $name): ?AdminPermission => AdminPermission::tryFrom($name),
            $role->permissions->pluck('name')->all(),
        )));
    }

    private function ensureCanManage(): void
    {
        $this->ensurePermission(AdminPermission::UsuariosGestionar);
    }
}

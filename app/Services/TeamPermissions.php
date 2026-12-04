<?php

namespace App\Services;

use App\AdminPermission;
use App\AdminRole;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Crea y mantiene los roles del equipo y su matriz de permisos (Spatie).
 */
class TeamPermissions
{
    public const string GUARD = 'web';

    /**
     * Crea los seis permisos si no existen.
     */
    public function ensurePermissions(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (AdminPermission::cases() as $permission) {
            Permission::findOrCreate($permission->value, self::GUARD);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * Crea el rol con sus permisos iniciales solo si aún no existe;
     * si ya existe se respeta la matriz editada desde Usuarios.
     */
    public function ensureRole(AdminRole $role): Role
    {
        $this->ensurePermissions();

        $existing = Role::query()->where('name', $role->value)->where('guard_name', self::GUARD)->first();

        if ($existing instanceof Role) {
            return $existing;
        }

        $created = Role::query()->create(['name' => $role->value, 'guard_name' => self::GUARD]);
        $this->sync($role, $role->defaultPermissions());

        return $created;
    }

    /**
     * Reemplaza los permisos de un rol. El Administrador siempre conserva todos.
     *
     * @param  list<AdminPermission>  $permissions
     */
    public function sync(AdminRole $role, array $permissions): void
    {
        if ($role === AdminRole::Administrador) {
            $permissions = AdminPermission::cases();
        }

        Role::findByName($role->value, self::GUARD)
            ->syncPermissions(array_map(fn (AdminPermission $permission): string => $permission->value, $permissions));

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}

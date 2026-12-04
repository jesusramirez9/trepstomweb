<?php

namespace Database\Seeders;

use App\AdminRole;
use App\Services\TeamPermissions;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Crea los seis permisos y la matriz inicial de roles.
     */
    public function run(TeamPermissions $teamPermissions): void
    {
        foreach (AdminRole::cases() as $role) {
            $teamPermissions->ensureRole($role);
        }
    }
}

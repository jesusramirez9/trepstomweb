<?php

namespace App\Policies;

use App\AdminPermission;
use App\Models\ClientUser;
use App\Models\Project;
use App\Models\User;

/**
 * Proyectos y sus cobros: permiso finanzas.ver. En el portal, solo los del propio cliente.
 */
class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccess(AdminPermission::FinanzasVer);
    }

    public function view(User|ClientUser $user, Project $project): bool
    {
        if ($user instanceof ClientUser) {
            return $project->client_id === $user->client_id;
        }

        return $user->canAccess(AdminPermission::FinanzasVer);
    }

    public function update(User $user, Project $project): bool
    {
        return $user->canAccess(AdminPermission::FinanzasVer);
    }

    /**
     * Registrar un cobro: el equipo de finanzas o el propio cliente desde el portal (voucher).
     */
    public function registerPayment(User|ClientUser $user, Project $project): bool
    {
        return $this->view($user, $project);
    }

    public function verifyPayment(User $user, Project $project): bool
    {
        return $user->canAccess(AdminPermission::FinanzasVer);
    }
}

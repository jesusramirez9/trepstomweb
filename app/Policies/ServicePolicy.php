<?php

namespace App\Policies;

use App\AdminPermission;
use App\Models\ClientUser;
use App\Models\Service;
use App\Models\User;

/**
 * Dominio y hosting. Contraseñas: contrasenas.ver. Verificar pagos: finanzas.ver.
 * En el portal, el cliente solo ve y paga sus propios servicios.
 */
class ServicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccess(AdminPermission::ClientesVer);
    }

    public function view(User|ClientUser $user, Service $service): bool
    {
        if ($user instanceof ClientUser) {
            return $service->client_id === $user->client_id;
        }

        return $user->canAccess(AdminPermission::ClientesVer);
    }

    public function create(User $user): bool
    {
        return $user->canAccess(AdminPermission::ClientesVer);
    }

    public function update(User $user, Service $service): bool
    {
        return $user->canAccess(AdminPermission::ClientesVer);
    }

    public function viewPasswords(User|ClientUser $user, Service $service): bool
    {
        if ($user instanceof ClientUser) {
            return $service->client_id === $user->client_id;
        }

        return $user->canAccess(AdminPermission::ContrasenasVer);
    }

    public function sendAccess(User $user, Service $service): bool
    {
        return $user->canAccess(AdminPermission::ContrasenasVer);
    }

    public function registerPayment(User|ClientUser $user, Service $service): bool
    {
        return $this->view($user, $service);
    }

    public function verifyPayment(User $user, Service $service): bool
    {
        return $user->canAccess(AdminPermission::FinanzasVer);
    }
}

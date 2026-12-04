<?php

namespace App\Policies;

use App\AdminPermission;
use App\Models\Client;
use App\Models\User;

/**
 * Clientes y su ficha: permiso clientes.ver.
 */
class ClientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccess(AdminPermission::ClientesVer);
    }

    public function view(User $user, Client $client): bool
    {
        return $user->canAccess(AdminPermission::ClientesVer);
    }

    public function create(User $user): bool
    {
        return $user->canAccess(AdminPermission::ClientesVer);
    }

    public function update(User $user, Client $client): bool
    {
        return $user->canAccess(AdminPermission::ClientesVer);
    }

    /**
     * Invitar al portal y ver la vista previa como cliente.
     */
    public function managePortal(User $user, Client $client): bool
    {
        return $user->canAccess(AdminPermission::ClientesVer);
    }
}

<?php

namespace App\Policies;

use App\AdminPermission;
use App\Models\Inquiry;
use App\Models\User;

/**
 * Consultas de la landing: permiso clientes.ver.
 */
class InquiryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccess(AdminPermission::ClientesVer);
    }

    public function update(User $user, Inquiry $inquiry): bool
    {
        return $user->canAccess(AdminPermission::ClientesVer);
    }
}

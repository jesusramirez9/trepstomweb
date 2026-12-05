<?php

namespace App\Policies;

use App\AdminPermission;
use App\Models\ClientUser;
use App\Models\Proposal;
use App\Models\User;
use App\ProposalStatus;

/**
 * Propuestas: permiso propuestas.gestionar. En el portal, el cliente solo acepta las suyas.
 */
class ProposalPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccess(AdminPermission::PropuestasGestionar);
    }

    public function view(User|ClientUser $user, Proposal $proposal): bool
    {
        if ($user instanceof ClientUser) {
            return $proposal->client_id === $user->client_id && $proposal->status !== ProposalStatus::Borrador;
        }

        return $user->canAccess(AdminPermission::PropuestasGestionar);
    }

    /**
     * Descargar el PDF: en el portal, solo las propuestas enviadas o aceptadas del propio cliente.
     */
    public function downloadPdf(User|ClientUser $user, Proposal $proposal): bool
    {
        if ($user instanceof ClientUser) {
            return $proposal->client_id === $user->client_id
                && in_array($proposal->status, [ProposalStatus::Enviada, ProposalStatus::Aceptada], true);
        }

        return $user->canAccess(AdminPermission::PropuestasGestionar);
    }

    public function create(User $user): bool
    {
        return $user->canAccess(AdminPermission::PropuestasGestionar);
    }

    public function update(User $user, Proposal $proposal): bool
    {
        return $user->canAccess(AdminPermission::PropuestasGestionar);
    }

    /**
     * Aceptar desde el portal: solo propuestas enviadas del propio cliente.
     */
    public function accept(User|ClientUser $user, Proposal $proposal): bool
    {
        if ($user instanceof ClientUser) {
            return $proposal->client_id === $user->client_id && $proposal->status === ProposalStatus::Enviada;
        }

        return $user->canAccess(AdminPermission::PropuestasGestionar);
    }
}

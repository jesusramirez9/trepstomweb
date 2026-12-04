<?php

namespace App\Livewire\Concerns;

use App\AdminPermission;
use App\Models\User;

/**
 * Pantallas del panel que dependen de un permiso del equipo (guard web).
 */
trait RequiereMiembroDelEquipo
{
    protected function teamMember(): User
    {
        $user = auth('web')->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }

    protected function ensurePermission(AdminPermission $permission): void
    {
        abort_unless($this->teamMember()->canAccess($permission), 403);
    }
}

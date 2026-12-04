<?php

namespace App;

enum AdminRole: string
{
    case Administrador = 'administrador';
    case Ventas = 'ventas';
    case Soporte = 'soporte';

    public function label(): string
    {
        return match ($this) {
            self::Administrador => 'Administrador',
            self::Ventas => 'Ventas',
            self::Soporte => 'Soporte',
        };
    }

    /**
     * Permisos con los que nace cada rol (la matriz es editable desde Usuarios).
     *
     * @return list<AdminPermission>
     */
    public function defaultPermissions(): array
    {
        return match ($this) {
            self::Administrador => AdminPermission::cases(),
            self::Ventas => [AdminPermission::ClientesVer, AdminPermission::PropuestasGestionar, AdminPermission::PlantillasEditar],
            self::Soporte => [AdminPermission::ClientesVer, AdminPermission::ContrasenasVer],
        };
    }
}

<?php

namespace App;

enum UserStatus: string
{
    case Activo = 'activo';
    case Invitado = 'invitado';

    public function label(): string
    {
        return match ($this) {
            self::Activo => 'Activo',
            self::Invitado => 'Invitado',
        };
    }

    public function tone(): StatusTone
    {
        return match ($this) {
            self::Activo => StatusTone::Success,
            self::Invitado => StatusTone::Warning,
        };
    }
}

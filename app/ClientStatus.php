<?php

namespace App;

enum ClientStatus: string
{
    case Prospecto = 'prospecto';
    case EnPropuesta = 'en_propuesta';
    case Activo = 'activo';
    case Inactivo = 'inactivo';

    public function label(): string
    {
        return match ($this) {
            self::Prospecto => 'Prospecto',
            self::EnPropuesta => 'En propuesta',
            self::Activo => 'Activo',
            self::Inactivo => 'Inactivo',
        };
    }

    public function tone(): StatusTone
    {
        return match ($this) {
            self::Prospecto => StatusTone::Warning,
            self::EnPropuesta => StatusTone::Brand,
            self::Activo => StatusTone::Success,
            self::Inactivo => StatusTone::Muted,
        };
    }
}

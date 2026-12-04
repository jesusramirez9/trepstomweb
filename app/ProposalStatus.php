<?php

namespace App;

enum ProposalStatus: string
{
    case Borrador = 'borrador';
    case Enviada = 'enviada';
    case Aceptada = 'aceptada';
    case Rechazada = 'rechazada';

    public function label(): string
    {
        return match ($this) {
            self::Borrador => 'Borrador',
            self::Enviada => 'Enviada',
            self::Aceptada => 'Aceptada',
            self::Rechazada => 'Rechazada',
        };
    }

    public function tone(): StatusTone
    {
        return match ($this) {
            self::Borrador => StatusTone::Neutral,
            self::Enviada => StatusTone::Info,
            self::Aceptada => StatusTone::Success,
            self::Rechazada => StatusTone::Brand,
        };
    }
}

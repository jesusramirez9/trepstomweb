<?php

namespace App;

enum InquiryStatus: string
{
    case Nueva = 'nueva';
    case Leida = 'leida';
    case Respondida = 'respondida';
    case Archivada = 'archivada';

    public function label(): string
    {
        return match ($this) {
            self::Nueva => 'Nueva',
            self::Leida => 'Leída',
            self::Respondida => 'Respondida',
            self::Archivada => 'Archivada',
        };
    }

    public function tone(): StatusTone
    {
        return match ($this) {
            self::Nueva => StatusTone::Solid,
            self::Leida => StatusTone::Neutral,
            self::Respondida => StatusTone::Success,
            self::Archivada => StatusTone::Muted,
        };
    }
}

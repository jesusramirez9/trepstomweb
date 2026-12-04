<?php

namespace App;

enum ProjectStatus: string
{
    case EnCurso = 'en_curso';
    case Entregado = 'entregado';

    public function label(): string
    {
        return match ($this) {
            self::EnCurso => 'En curso',
            self::Entregado => 'Entregado',
        };
    }

    public function tone(): StatusTone
    {
        return match ($this) {
            self::EnCurso => StatusTone::Info,
            self::Entregado => StatusTone::Neutral,
        };
    }
}

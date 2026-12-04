<?php

namespace App;

/**
 * Combinaciones de fondo y texto de las píldoras de estado del handoff.
 */
enum StatusTone: string
{
    case Success = 'success';
    case Warning = 'warning';
    case Info = 'info';
    case Neutral = 'neutral';
    case Muted = 'muted';
    case Brand = 'brand';
    case Solid = 'solid';

    public function classes(): string
    {
        return match ($this) {
            self::Success => 'bg-success-bg text-success',
            self::Warning => 'bg-warning-bg text-warning',
            self::Info => 'bg-info-bg text-info',
            self::Neutral => 'bg-neutral-bg text-neutral',
            self::Muted => 'bg-neutral-bg text-muted',
            self::Brand => 'bg-tint text-brand-red',
            self::Solid => 'bg-brand-red text-white',
        };
    }
}

<?php

namespace App;

enum ServiceType: string
{
    case DominioHosting = 'dominio_hosting';
    case SoloDominio = 'solo_dominio';
    case SoloHosting = 'solo_hosting';

    public function label(): string
    {
        return match ($this) {
            self::DominioHosting => 'Dominio + hosting',
            self::SoloDominio => 'Solo dominio',
            self::SoloHosting => 'Solo hosting',
        };
    }
}
